<?php

namespace App\Http\Controllers;

use App\Events\NewReservationEvent;
use App\Events\RefreshDashboardEvent;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\NewRoomReservationDownPayment;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Penting: gunakan facade Auth!
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Cek autentikasi user
        if (!Auth::check()) {
            Alert::error('Please Login First!');
            return redirect('/login');
        }

        if (!$this->isValidStay($request->from, $request->to)) {
            Alert::error('Tanggal Tidak Valid');
            return back();
        }

        $stayfrom = Carbon::parse($request->from);
        $stayuntil = Carbon::parse($request->to);
        $room = Room::where('id', $request->room)->first();

        // Cek ketersediaan kamar
        $cektransaksi = Transaction::where('room_id', $request->room)
            ->overlapping($stayfrom, $stayuntil)
            ->get();

        if ($cektransaksi->count() > 0) {
            Alert::error('Kamar Tidak Tersedia');
            return back();
        }

        // Ambil data customer
        if ($request->customer == null) {
            $auth = Auth::user()->Customer->id;
            $customer = Customer::where('id', $auth)->first();
        } else {
            $customer = Customer::where('id', $request->customer)->first();
        }

        $price = $room->price;
        $dayDifference = $stayfrom->diffInDays($stayuntil);
        $total = $price * $dayDifference;

        // Exclude metode pembayaran tertentu (misal: id 1)
        $paymentmethodnotid = [1];
        $paymentmet = PaymentMethod::whereNotIn('id', $paymentmethodnotid)->get();

        return view('frontend.order', compact('customer', 'room', 'stayfrom', 'dayDifference', 'stayuntil', 'total', 'paymentmet'));
    }

    public function order(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Guests may only book for themselves, whatever the form says.
        if (!Auth::user()->is_admin) {
            $request->merge(['customer' => Auth::user()->c_id]);
        }

        if (!$this->isValidStay($request->check_in, $request->check_out)) {
            Alert::error('Tanggal Tidak Valid');
            return back();
        }

        $request->validate([
            'room' => 'required|exists:rooms,id',
            'customer' => 'required|exists:customers,id',
            'payment_method_id' => 'required|exists:payment_methods,id|not_in:1',
        ]);

        $rooms = Room::where('id', $request->room)->first();
        $customers = Customer::where('id', $request->customer)->first();

        // Cek transaksi apakah kamar sudah dibooking
        $stayfrom = Carbon::parse($request->check_in);
        $stayuntil = Carbon::parse($request->check_out);
        $cektransaksi = Transaction::where('room_id', $request->room)
            ->overlapping($stayfrom, $stayuntil)
            ->get();

        if ($cektransaksi->count() > 0) {
            Alert::error('Kamar Tidak Tersedia');
            return back();
        }

        if ($customers->nik == null) {
            Alert::error('Kesalahan Data', 'Mohon Isi Data NIK');
            return redirect('myaccount');
        }

        $transaction = $this->storetransaction($request, $rooms);
        $status = 'Pending';
        $payment = $this->storepayment($request, $transaction, $rooms->price, $status);

        // Notifikasi ke admin
        $superAdmins = User::where('is_admin', 1)->get();
        foreach ($superAdmins as $superAdmin) {
            $message = 'Reservation added by ' . $customers->name;
            event(new NewReservationEvent($message, $superAdmin));
            $superAdmin->notify(new NewRoomReservationDownPayment($transaction, $payment));
        }
        event(new RefreshDashboardEvent("Someone reserved a room"));

        $inv = Payment::where('c_id', $request->customer)->orderBy('id', 'desc')->first();
        Alert::success('Thanks!', 'Room ' . $rooms->no . ' Has been reservated. Please Pay now!');
        return redirect('/bayar/' . $inv->Transaction->id);
    }

    public function invoice($id)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $p = Payment::with('Customer', 'Transaction', 'Methode')->findOrFail($id);
        $this->abortUnlessOwner($p->c_id);
        if ($p->status == 'Pending') {
            return abort(404);
        }
        return view('frontend.invoice', compact('p'));
    }

    public function pembayaran($id)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        $t = Transaction::findOrFail($id);
        $this->abortUnlessOwner($t->c_id);
        $pmi = [1];
        $pay = $t->Payments->whereNotIn('payment_method_id', $pmi)->first();
        if ($pay->status == 'Pending' && $pay->image != null) {
            return back();
        }
        $price = Room::where('id', $t->Room->id)->first()->price;
        return view('frontend.bayar', compact('t', 'price', 'pay'));
    }

    public function bayar(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        // Check ownership before the upload is written to disk.
        $payment = Payment::findOrFail($request->id);
        $this->abortUnlessOwner($payment->c_id);
        abort_unless($payment->status == 'Pending', 404);

        $request->validate([
            'image' => 'required|image|file|max:3072', // 3MB max
        ]);
        $image = $request->file('image')->store('bukti-images', 'public');
        $payment->update([
            'image' => $image,
        ]);
        Alert::success('Pembayaran Berhasil', 'Tunggu Konfirmasi!');
        return redirect('/history');
    }

    private function storetransaction($request, $rooms)
    {
        return Transaction::create([
            'room_id' => $rooms->id,
            'c_id' => $request->customer,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => 'Reservation'
        ]);
    }

    private function isValidStay($from, $to): bool
    {
        return Validator::make(['from' => $from, 'to' => $to], [
            'from' => 'required|date|after_or_equal:today',
            'to' => 'required|date|after:from',
        ])->passes();
    }

    // 404 instead of 403 so other people's booking ids are not confirmed.
    private function abortUnlessOwner($customerId): void
    {
        abort_unless(Auth::user()->is_admin || Auth::user()->c_id == $customerId, 404);
    }

    private function storepayment($request, $transaction, $price, string $status)
    {
        $count = Payment::count() + 1;
        return Payment::create([
            'c_id' => $request->customer,
            'transaction_id' => $transaction->id,
            'price' => $price,
            'status' => $status,
            'payment_method_id' => $request->payment_method_id,
            'invoice' =>  '0' . $request->customer . 'INV' . $count . Str::random(4)
        ]);
    }
}
