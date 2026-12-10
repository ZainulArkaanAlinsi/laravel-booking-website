<?php

namespace Tests\Feature;

use App\Models\HotelBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelBookingTest extends TestCase
{
    use RefreshDatabase;

    private User $guest;

    // In-memory database only, so RefreshDatabase can never wipe a real one.
    public function createApplication()
    {
        $app = parent::createApplication();
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.url', null);
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('services.liteapi.key', 'sandbox_test');
        $app['config']->set('cache.default', 'array');

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.liteapi.key' => 'sandbox_test']);
        $this->withoutVite();
        $this->seed();
        Http::preventStrayRequests();
        $this->guest = User::where('username', 'Customer')->firstOrFail();
    }

    private function offerKey(): string
    {
        $key = str_repeat('k', 40);
        Cache::put('hotel.offer.' . $key, [
            'offer_id' => 'OFFER-1', 'name' => 'Deluxe', 'price' => 500000, 'refundable' => true, 'extras' => 0,
            'hotel_id' => 'lp1', 'hotel_name' => 'Hotel Contoh',
            'hotel_address' => 'Jalan Uji 1', 'hotel_phone' => '+62 22 000000',
            'from' => '2031-05-01', 'to' => '2031-05-03', 'adults' => 2,
        ], 600);

        return $key;
    }

    private function details(array $override = []): array
    {
        return $override + [
            'first_name' => 'Budi', 'last_name' => 'Uji', 'email' => 'budi@example.com',
            'phone' => '+62 812 0000 0000', 'agree' => '1', 'payment_method' => 'qris',
        ];
    }

    private function fake(mixed $bookResponse = null): void
    {
        Http::fake([
            '*/rates/prebook' => Http::response(['data' => ['prebookId' => 'PRE-1', 'price' => 510000, 'currency' => 'IDR', 'priceDifferencePercent' => 2]]),
            '*/rates/book' => $bookResponse ?? Http::response(['data' => ['bookingId' => 'BK-1', 'status' => 'CONFIRMED', 'hotelConfirmationCode' => 'HC-9']]),
            '*/bookings?clientReference=*' => Http::response(['data' => [['bookingId' => 'BK-2', 'status' => 'CONFIRMED']]]),
            '*/bookings/BK-1' => Http::response(['data' => ['status' => 'CANCELLED']]),
        ]);
    }

    private function checkout(): void
    {
        $this->actingAs($this->guest)->post('/hotel-checkout', ['offer' => $this->offerKey()])
            ->assertOk()->assertSee('Rp 510.000')->assertSee('Harga berubah')
            ->assertSeeInOrder(['Bayar &amp; pesan (simulasi)', 'Kamar, 2 malam', 'Total (simulasi)'], false);
    }

    public function test_guest_books_with_the_price_the_provider_locked_and_can_cancel(): void
    {
        $this->fake();
        $this->checkout();

        // A price sent by the browser is ignored.
        $this->post('/hotel-book', $this->details(['price' => 1]))->assertRedirect('/history');

        $booking = HotelBooking::sole();
        $this->assertSame([HotelBooking::CONFIRMED, 'BK-1', 510000.0], [$booking->status, $booking->provider_booking_id, $booking->price]);
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/rates/book')
            && $r['clientReference'] === $booking->reference
            && $r['payment'] === ['method' => 'ACC_CREDIT_CARD']);

        // A second submit does not book again.
        $this->post('/hotel-book', $this->details())->assertRedirect('/history');
        $this->assertSame(1, HotelBooking::count());

        $this->get('/history')->assertSee('Hotel Contoh')->assertSee('Terkonfirmasi');
        $this->get("/hotel-bookings/{$booking->id}")->assertOk()
            ->assertSee('Jalan Uji 1')->assertSee('+62 22 000000')->assertSee('QRIS (simulasi)')->assertSee('Bukan bukti pembayaran')
            ->assertSeeInOrder(['Pesanan dibuat', 'Dikonfirmasi hotel', 'Check-in', 'Check-out']);
        $this->post("/hotel-bookings/{$booking->id}/cancel")->assertRedirect('/history');
        $this->assertSame(HotelBooking::CANCELLED, $booking->fresh()->status);
        $this->get("/hotel-bookings/{$booking->id}")->assertSee('Pesanan ini tidak berlaku lagi.')->assertDontSee('Dikonfirmasi hotel');
    }

    public function test_checkout_never_goes_below_the_price_shown_on_the_hotel_page(): void
    {
        // Prebook returns the raw rate, which can be lower than the public selling price.
        Http::fake([
            '*/rates/prebook' => Http::response(['data' => ['prebookId' => 'PRE-1', 'price' => 434783, 'currency' => 'IDR', 'priceDifferencePercent' => 2]]),
            '*/rates/book' => Http::response(['data' => ['bookingId' => 'BK-1', 'status' => 'CONFIRMED']]),
        ]);

        $this->actingAs($this->guest)->post('/hotel-checkout', ['offer' => $this->offerKey()])
            ->assertOk()->assertSee('Rp 500.000')->assertDontSee('Rp 434.783')->assertDontSee('Harga berubah');

        $this->post('/hotel-book', $this->details());
        $this->assertSame(500000.0, HotelBooking::sole()->price);
    }

    public function test_invalid_guest_details_book_nothing(): void
    {
        $this->fake();
        $this->checkout();

        $this->post('/hotel-book', $this->details(['phone' => 'abc']))->assertRedirect('/hotels');
        $this->post('/hotel-book', $this->details(['payment_method' => 'uang-asli']))->assertRedirect('/hotels');
        $this->assertSame(0, HotelBooking::count());
    }

    public function test_rejected_booking_is_marked_failed(): void
    {
        $this->fake(Http::response(['error' => ['code' => 4002]], 400));
        $this->checkout();
        $this->post('/hotel-book', $this->details());

        $this->assertSame(HotelBooking::FAILED, HotelBooking::sole()->status);
    }

    public function test_server_error_leaves_the_booking_unknown_until_checked(): void
    {
        $this->fake(Http::response([], 500));
        $this->checkout();
        $this->post('/hotel-book', $this->details());

        $booking = HotelBooking::sole();
        $this->assertSame(HotelBooking::UNKNOWN, $booking->status);

        $this->post("/hotel-bookings/{$booking->id}/refresh");
        $this->assertSame(HotelBooking::CONFIRMED, $booking->fresh()->status);
    }

    public function test_only_the_owner_may_touch_a_booking(): void
    {
        $this->fake();
        $this->checkout();
        $this->post('/hotel-book', $this->details());
        $booking = HotelBooking::sole();

        $other = User::where('username', '!=', 'Customer')->firstOrFail();
        $this->actingAs($other)->post("/hotel-bookings/{$booking->id}/cancel")->assertNotFound();
        $this->assertSame(HotelBooking::CONFIRMED, $booking->fresh()->status);

        // An admin may read the voucher; another guest may not.
        $this->actingAs($other)->get("/hotel-bookings/{$booking->id}")->assertOk();
        $this->get('/dashboard')->assertOk()->assertSee('Hotel Contoh');
        $stranger = User::create([
            'c_id' => \App\Models\Customer::create(['name' => 'Asing'])->id,
            'username' => 'asing', 'password' => bcrypt('rahasia-panjang'), 'is_admin' => 0,
        ]);
        $this->actingAs($stranger)->get("/hotel-bookings/{$booking->id}")->assertNotFound();
    }

    public function test_visitors_must_log_in_and_a_live_key_disables_booking(): void
    {
        Http::fake();

        $this->post('/hotel-checkout', ['offer' => $this->offerKey()])->assertRedirect('/login');

        config(['services.liteapi.key' => 'prod_x']);
        $this->actingAs($this->guest)->post('/hotel-checkout', ['offer' => $this->offerKey()])->assertNotFound();

        Http::assertNothingSent();
    }
}
