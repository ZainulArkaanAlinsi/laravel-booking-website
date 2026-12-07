<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DownPaymentAndExpiryTest extends TestCase
{
    use RefreshDatabase;

    private Room $room;

    private User $guest;

    private User $admin;

    // Force an in-memory database so RefreshDatabase can never wipe a real one.
    public function createApplication()
    {
        $app = parent::createApplication();
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.url', null);
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
        Payment::query()->delete();
        Transaction::query()->delete();
        Storage::fake('public');

        $this->room = Room::orderBy('id')->firstOrFail();
        $this->guest = User::where('username', 'Customer')->firstOrFail();
        $this->guest->Customer->update(['nik' => '1234567890123456']);
        $this->admin = User::where('is_admin', 1)->firstOrFail();
    }

    private function order(string $from = '2031-06-10', string $to = '2031-06-13')
    {
        return $this->actingAs($this->guest)->post('/order/post', [
            'room' => $this->room->id,
            'check_in' => $from,
            'check_out' => $to,
            'payment_method_id' => 2,
        ]);
    }

    private function bookingAged(int $hours, ?string $image = null, int $method = 2): Payment
    {
        $this->travel(-$hours)->hours();
        $transaction = Transaction::create([
            'room_id' => $this->room->id,
            'c_id' => $this->guest->c_id,
            'check_in' => '2031-06-10',
            'check_out' => '2031-06-13',
            'status' => 'Reservation',
        ]);
        $payment = Payment::create([
            'c_id' => $this->guest->c_id,
            'transaction_id' => $transaction->id,
            'price' => 1000,
            'status' => 'Pending',
            'payment_method_id' => $method,
            'invoice' => 'TEST-INV',
            'image' => $image,
        ]);
        $this->travelBack();

        return $payment;
    }

    public function test_guest_pays_half_of_the_whole_stay(): void
    {
        $this->order();

        $payment = Payment::firstOrFail();
        $this->assertEquals($this->room->price * 3 * 0.5, $payment->price);

        $this->actingAs($this->guest)->get('/bayar/' . $payment->transaction_id)
            ->assertOk()
            ->assertSee('Rp ' . number_format($payment->price, 0, ',', '.'));
    }

    public function test_unpaid_booking_expires_after_24_hours_and_frees_the_room(): void
    {
        $payment = $this->bookingAged(25);

        $this->artisan('bookings:expire')->assertSuccessful();

        $this->assertSame('Expired', $payment->fresh()->status);
        $this->assertSame('Expired', $payment->fresh()->Transaction->status);
        $this->assertSame(0, Transaction::overlapping('2031-06-10', '2031-06-13')->count());
        $this->order();
        $this->assertSame(2, Transaction::count());
    }

    public function test_recent_paid_proof_and_admin_bookings_are_kept(): void
    {
        $recent = $this->bookingAged(23);
        $withProof = $this->bookingAged(48, 'bukti-images/a.jpg');
        $walkIn = $this->bookingAged(48, null, 1);

        $this->artisan('bookings:expire')->assertSuccessful();

        foreach ([$recent, $withProof, $walkIn] as $payment) {
            $this->assertSame('Pending', $payment->fresh()->status);
        }
    }

    public function test_proof_is_refused_after_the_deadline_even_before_the_scheduler_runs(): void
    {
        $payment = $this->bookingAged(25);

        $this->actingAs($this->guest)
            ->post('/bayar', ['id' => $payment->id, 'image' => UploadedFile::fake()->image('a.jpg')])
            ->assertRedirect('/history');

        $this->assertNull($payment->fresh()->image);
        $this->assertSame('Expired', $payment->fresh()->status);
    }

    public function test_expired_booking_cannot_be_paid_confirmed_or_invoiced(): void
    {
        $payment = $this->bookingAged(25);
        $this->artisan('bookings:expire');

        $this->actingAs($this->guest)->get('/bayar/' . $payment->transaction_id)->assertRedirect('/history');
        $this->actingAs($this->guest)->get('/invoice/' . $payment->id)->assertNotFound();
        $this->actingAs($this->guest)->get('/history')->assertOk()->assertSee('Kedaluwarsa');
        $this->actingAs($this->admin)->post('/dashboard/payment/confirm', ['id' => $payment->id])->assertNotFound();

        $this->assertSame('Expired', $payment->fresh()->status);
        $this->assertEquals(0, $payment->fresh()->Transaction->getTotalPayment());
    }

    public function test_expired_booking_is_left_out_of_admin_order_lists(): void
    {
        $this->bookingAged(25);
        $this->artisan('bookings:expire');

        $this->actingAs($this->admin)->get('/dashboard/order')
            ->assertOk()->assertViewHas('transaction', fn ($list) => $list->isEmpty());
        $this->actingAs($this->admin)->get('/dashboard/order/history')
            ->assertOk()->assertViewHas('transaction', fn ($list) => $list->isEmpty());
    }
}
