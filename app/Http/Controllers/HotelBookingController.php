<?php

namespace App\Http\Controllers;

use App\Models\HotelBooking;
use App\Services\LiteApi;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class HotelBookingController extends Controller
{
    /** Lock the chosen offer at the provider and show the final price before booking. */
    public function checkout(Request $request, LiteApi $api)
    {
        abort_unless($api->bookingEnabled(), 404);

        if (Auth::guest()) {
            return redirect('/login')->with('error', 'Masuk dulu untuk memesan hotel.');
        }

        // The browser only sends a key; hotel, dates and offer come from our own cache.
        $offer = Cache::get('hotel.offer.' . $request->validate(['offer' => ['required', 'alpha_num', 'size:40']])['offer']);

        if (! $offer) {
            return redirect('/hotels')->with('error', 'Penawaran sudah kedaluwarsa. Cari lagi.');
        }

        try {
            $prebook = $api->prebook($offer['offer_id']);
        } catch (RuntimeException $e) {
            report($e);
            $prebook = [];
        }

        if (empty($prebook['prebookId']) || ! isset($prebook['price'])) {
            return back()->with('error', 'Kamar ini baru saja tidak tersedia. Pilih penawaran lain.');
        }

        $tag = $prebook['roomTypes'][0]['rates'][0]['cancellationPolicies']['refundableTag'] ?? null;

        // Prebook returns the raw rate. Never charge below the price the guest was shown,
        // which already respects the provider's minimum selling price.
        $price = max((float) $prebook['price'], (float) $offer['price']);

        $checkout = [
            'prebook_id' => $prebook['prebookId'],
            'reference' => (string) Str::uuid(),
            'hotel_id' => $offer['hotel_id'],
            'hotel_name' => $offer['hotel_name'],
            'hotel_address' => $offer['hotel_address'] ?? null,
            'hotel_phone' => $offer['hotel_phone'] ?? null,
            'checkin_time' => $offer['checkin_time'] ?? null,
            'checkout_time' => $offer['checkout_time'] ?? null,
            'room_name' => $offer['name'],
            'check_in' => $offer['from'],
            'check_out' => $offer['to'],
            'adults' => $offer['adults'],
            'price' => $price,
            'currency' => $prebook['currency'] ?? 'IDR',
            'refundable' => $tag ? $tag === 'RFN' : $offer['refundable'],
        ];
        $request->session()->put('hotel.checkout', $checkout);

        return view('hotels.checkout', [
            'checkout' => $checkout,
            'extras' => $offer['extras'],
            'priceChanged' => round($price) !== round((float) $offer['price']),
            'termsChanged' => ! empty($prebook['cancellationChanged']) || ! empty($prebook['boardChanged']),
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request, LiteApi $api)
    {
        abort_unless($api->bookingEnabled() && Auth::check(), 404);

        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'regex:/^\+?[0-9 \-]{8,20}$/'],
            'payment_method' => ['required', Rule::in(array_keys(config('hotel.payment_methods')))],
            'agree' => ['accepted'],
        ]);

        // The checkout page came from a POST, so there is no page to go "back" to.
        if ($validator->fails()) {
            return redirect('/hotels')->with('error', $validator->errors()->first() . ' Pilih kamar lagi.');
        }

        $guest = $validator->validated();

        // pull() empties the session and the route blocks it, so a double click cannot book twice.
        $checkout = $request->session()->pull('hotel.checkout');

        if (! $checkout) {
            return redirect('/history')->with('error', 'Sesi pemesanan sudah dipakai. Cek riwayat sebelum memesan lagi.');
        }

        // Saved before the provider call, so no booking can exist without a local trace.
        $booking = HotelBooking::create(array_merge(
            collect($checkout)->except('prebook_id')->all(),
            [
                'user_id' => Auth::id(),
                'guest_name' => $guest['first_name'] . ' ' . $guest['last_name'],
                'guest_email' => $guest['email'],
                'guest_phone' => $guest['phone'],
                'payment_method' => $guest['payment_method'],
                'status' => HotelBooking::PROCESSING,
            ],
        ));

        try {
            $this->apply($booking, $api->book($checkout['prebook_id'], $booking->reference, $guest));
        } catch (RuntimeException $e) {
            report($e);
            $previous = $e->getPrevious();
            $status = $previous instanceof RequestException ? $previous->response->status() : 0;
            // A clear 4xx rejection means no booking. A timeout, 5xx or conflict may still have booked.
            $booking->update([
                'status' => $status >= 400 && $status < 500 && $status !== 409 ? HotelBooking::FAILED : HotelBooking::UNKNOWN,
            ]);
        }

        return redirect('/history')->with(...match ($booking->status) {
            HotelBooking::CONFIRMED => ['success', 'Pesanan terkonfirmasi. Pembayaran hanya simulasi.'],
            HotelBooking::FAILED => ['error', 'Pesanan ditolak penyedia. Tidak ada yang dipesan.'],
            default => ['error', 'Status pesanan belum pasti. Jangan pesan ulang, tekan "Cek status".'],
        });
    }

    public function voucher(HotelBooking $booking)
    {
        if (Auth::guest()) {
            return redirect('/login');
        }
        abort_unless($booking->user_id === Auth::id() || Auth::user()->is_admin, 404);

        return view('hotels.voucher', compact('booking'));
    }

    public function refresh(LiteApi $api, HotelBooking $booking)
    {
        $this->authorizeOwner($api, $booking);

        try {
            $found = $api->findBooking($booking->reference);
        } catch (RuntimeException $e) {
            report($e);

            return redirect('/history')->with('error', 'Status belum bisa dicek. Coba lagi sebentar.');
        }

        if (! $found) {
            return redirect('/history')->with('error', 'Penyedia belum mencatat pesanan ini.');
        }

        $this->apply($booking, $found);

        return redirect('/history')->with('success', 'Status diperbarui.');
    }

    public function cancel(LiteApi $api, HotelBooking $booking)
    {
        $this->authorizeOwner($api, $booking);
        abort_unless($booking->status === HotelBooking::CONFIRMED && $booking->provider_booking_id, 404);

        try {
            $result = $api->cancel($booking->provider_booking_id);
        } catch (RuntimeException $e) {
            report($e);

            return redirect('/history')->with('error', 'Pembatalan belum berhasil. Pesanan masih aktif.');
        }

        if (! str_starts_with((string) ($result['status'] ?? ''), 'CANCEL')) {
            return redirect('/history')->with('error', 'Penyedia belum mengonfirmasi pembatalan. Pesanan masih aktif.');
        }

        $booking->update(['status' => HotelBooking::CANCELLED]);

        return redirect('/history')->with('success', 'Pesanan hotel dibatalkan.');
    }

    private function apply(HotelBooking $booking, array $result): void
    {
        $status = (string) ($result['status'] ?? '');

        $booking->update([
            'provider_booking_id' => $result['bookingId'] ?? $booking->provider_booking_id,
            'confirmation_code' => $result['hotelConfirmationCode'] ?? $booking->confirmation_code,
            // The provider spells it both CANCELED and CANCELLED.
            'status' => match (true) {
                $status === 'CONFIRMED' => HotelBooking::CONFIRMED,
                str_starts_with($status, 'CANCEL') => HotelBooking::CANCELLED,
                default => HotelBooking::UNKNOWN,
            },
        ]);
    }

    private function authorizeOwner(LiteApi $api, HotelBooking $booking): void
    {
        abort_unless($api->bookingEnabled() && Auth::check() && $booking->user_id === Auth::id(), 404);
    }
}
