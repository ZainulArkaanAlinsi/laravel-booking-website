<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSafetyTest extends TestCase
{
    use RefreshDatabase;

    private User $guest;

    private User $other;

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

        $this->guest = User::where('username', 'Customer')->firstOrFail();
        $this->admin = User::where('is_admin', 1)->firstOrFail();
        $this->other = User::create([
            'c_id' => Customer::create(['name' => 'Other'])->id,
            'username' => 'other',
            'email' => 'other@example.com',
            'password' => bcrypt('secret'),
            'is_admin' => 0,
        ]);
    }

    private function booking(?string $image = null): Payment
    {
        $transaction = Transaction::create([
            'room_id' => Room::value('id'),
            'c_id' => $this->guest->c_id,
            'check_in' => '2031-06-10',
            'check_out' => '2031-06-12',
            'status' => 'Reservation',
        ]);

        return Payment::create([
            'c_id' => $this->guest->c_id,
            'transaction_id' => $transaction->id,
            'price' => 1000,
            'status' => 'Pending',
            'payment_method_id' => 2,
            'invoice' => 'TEST-INV',
            'image' => $image,
        ]);
    }

    public function test_guest_cancels_an_unpaid_booking_and_frees_the_room(): void
    {
        $payment = $this->booking();

        $this->actingAs($this->guest)->post("/history/{$payment->id}/cancel")->assertRedirect('/history');

        $this->assertSame('Cancelled', $payment->fresh()->status);
        $this->assertSame(0, Transaction::overlapping('2031-06-10', '2031-06-12')->count());
        $this->actingAs($this->guest)->get('/history')->assertSee('Dibatalkan');
        $this->actingAs($this->guest)->get("/invoice/{$payment->id}")->assertNotFound();
        $this->actingAs($this->guest)->get("/bayar/{$payment->transaction_id}")->assertRedirect('/history');
    }

    public function test_cancel_is_limited_to_the_owner_and_to_unpaid_bookings(): void
    {
        $unpaid = $this->booking();
        $withProof = $this->booking('bukti-images/a.jpg');

        $this->post("/history/{$unpaid->id}/cancel")->assertRedirect('/login');
        $this->actingAs($this->other)->post("/history/{$unpaid->id}/cancel")->assertNotFound();
        $this->actingAs($this->guest)->post("/history/{$withProof->id}/cancel")->assertNotFound();

        $this->assertSame('Pending', $unpaid->fresh()->status);
        $this->assertSame('Pending', $withProof->fresh()->status);
    }

    public function test_profile_cannot_take_another_accounts_username_or_email(): void
    {
        $this->actingAs($this->guest)->from('/myaccount')->post("/myaccount/{$this->guest->id}/update", [
            'name' => 'Guest',
            'username' => 'other',
            'email' => 'other@example.com',
        ])->assertSessionHasErrors(['username', 'email']);

        $this->assertSame('Customer', $this->guest->fresh()->username);
    }

    public function test_profile_keeps_its_own_username_and_email(): void
    {
        $this->actingAs($this->other)->post("/myaccount/{$this->other->id}/update", [
            'name' => 'Renamed',
            'username' => 'other',
            'email' => 'other@example.com',
        ])->assertSessionHasNoErrors()->assertRedirect('/myaccount');

        $this->assertSame('Renamed', $this->other->fresh()->Customer->name);
    }

    public function test_admin_update_checks_uniqueness_too(): void
    {
        $this->actingAs($this->admin)->post('/dashboard/user/update', [
            'id' => $this->other->id,
            'username' => 'Customer',
        ])->assertSessionHasErrors('username');
    }

    public function test_destructive_links_no_longer_work_with_get(): void
    {
        $this->actingAs($this->admin);

        $this->get("/dashboard/user/{$this->other->id}/delete")->assertStatus(405);
        $this->get('/dashboard/data/room/1/delete')->assertStatus(405);
        $this->get('/dashboard/data/status/1/delete')->assertStatus(405);
        $this->get('/dashboard/data/room/image/1/delete')->assertStatus(405);
        $this->get("/myaccount/{$this->admin->id}/delete-foto")->assertStatus(405);

        $this->assertNotNull($this->other->fresh());
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/rooms', '/facilities', '/about', '/contact'] as $url) {
            $this->get($url)->assertOk()->assertSee(config('hotel.address'));
        }
    }
}
