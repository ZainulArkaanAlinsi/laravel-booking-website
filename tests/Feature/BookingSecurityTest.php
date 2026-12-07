<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingSecurityTest extends TestCase
{
    use RefreshDatabase;

    private Room $room;

    private User $owner;

    private User $stranger;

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
        $this->owner = User::where('username', 'Customer')->firstOrFail();
        $this->owner->Customer->update(['nik' => '1234567890123456']);
        $this->admin = User::where('is_admin', 1)->firstOrFail();

        $customer = Customer::create(['name' => 'Stranger']);
        $this->stranger = User::create([
            'c_id' => $customer->id,
            'username' => 'stranger',
            'password' => bcrypt('secret'),
            'is_admin' => 0,
        ]);
    }

    private function booking(string $status = 'Pending'): Payment
    {
        $transaction = Transaction::create([
            'room_id' => $this->room->id,
            'c_id' => $this->owner->c_id,
            'check_in' => '2031-05-10',
            'check_out' => '2031-05-12',
            'status' => 'Reservation',
        ]);

        return Payment::create([
            'c_id' => $this->owner->c_id,
            'transaction_id' => $transaction->id,
            'price' => $this->room->price,
            'status' => $status,
            'payment_method_id' => 2,
            'invoice' => 'TEST-INV',
        ]);
    }

    private function orderData(array $override = []): array
    {
        return array_merge([
            'room' => $this->room->id,
            'customer' => $this->owner->c_id,
            'check_in' => '2031-06-10',
            'check_out' => '2031-06-12',
            'price' => $this->room->price,
            'payment_method_id' => 2,
        ], $override);
    }

    public function test_price_and_customer_come_from_the_server(): void
    {
        $this->actingAs($this->owner)->post('/order/post', $this->orderData([
            'price' => 1,
            'customer' => $this->stranger->c_id,
        ]));

        $payment = Payment::firstOrFail();
        $this->assertEquals($this->room->price, $payment->price);
        $this->assertEquals($this->owner->c_id, $payment->c_id);
        $this->assertEquals($this->owner->c_id, $payment->Transaction->c_id);
    }

    public function test_guest_cannot_create_a_booking(): void
    {
        $this->post('/order/post', $this->orderData())->assertRedirect('/login');

        $this->assertSame(0, Transaction::count());
    }

    public static function invalidStays(): array
    {
        return [
            'check-out before check-in' => ['2031-06-12', '2031-06-10'],
            'zero nights' => ['2031-06-10', '2031-06-10'],
            'in the past' => ['2020-01-01', '2020-01-03'],
            'missing check-out' => ['2031-06-10', ''],
        ];
    }

    /** @dataProvider invalidStays */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalidStays')]
    public function test_invalid_stay_is_rejected(string $from, string $to): void
    {
        $this->actingAs($this->owner)->from('/rooms')
            ->post('/order', ['room' => $this->room->id, 'from' => $from, 'to' => $to])
            ->assertRedirect('/rooms');

        $this->actingAs($this->owner)->from('/rooms')
            ->post('/order/post', $this->orderData(['check_in' => $from, 'check_out' => $to]))
            ->assertRedirect('/rooms');

        $this->assertSame(0, Transaction::count());
    }

    public function test_guest_is_sent_to_login_for_payment_pages(): void
    {
        $payment = $this->booking();

        $this->get('/bayar/' . $payment->transaction_id)->assertRedirect('/login');
        $this->get('/invoice/' . $payment->id)->assertRedirect('/login');
        $this->post('/bayar', ['id' => $payment->id, 'image' => UploadedFile::fake()->image('a.jpg')])
            ->assertRedirect('/login');
        $this->assertNull($payment->fresh()->image);
    }

    public function test_other_customer_cannot_see_or_change_a_payment(): void
    {
        $payment = $this->booking();
        $paid = $this->booking('Down Payment');

        $this->actingAs($this->stranger)->get('/bayar/' . $payment->transaction_id)->assertNotFound();
        $this->actingAs($this->stranger)->get('/invoice/' . $paid->id)->assertNotFound();
        $this->actingAs($this->stranger)
            ->post('/bayar', ['id' => $payment->id, 'image' => UploadedFile::fake()->image('a.jpg')])
            ->assertNotFound();
        $this->assertNull($payment->fresh()->image);
    }

    public function test_owner_and_admin_keep_access(): void
    {
        $payment = $this->booking();
        $paid = $this->booking('Down Payment');

        $this->actingAs($this->owner)->get('/bayar/' . $payment->transaction_id)->assertOk();
        $this->actingAs($this->owner)->get('/invoice/' . $paid->id)->assertOk();
        $this->actingAs($this->admin)->get('/invoice/' . $paid->id)->assertOk();
        $this->actingAs($this->owner)
            ->post('/bayar', ['id' => $payment->id, 'image' => UploadedFile::fake()->image('a.jpg')])
            ->assertRedirect('/history');
        $this->assertNotNull($payment->fresh()->image);
    }

    public function test_admin_order_rejects_an_overlapping_stay(): void
    {
        $this->booking();

        // Starts inside the booked 10 to 12 May stay and ends after it.
        $this->actingAs($this->admin)->from('/dashboard/order')->post('/dashboard/order/pay', [
            'room' => $this->room->id,
            'customer' => $this->stranger->c_id,
            'check_in' => '2031-05-11',
            'check_out' => '2031-05-14',
            'downPayment' => $this->room->price * 3,
        ]);

        $this->assertSame(1, Transaction::count());
    }

    public function test_admin_order_allows_check_in_on_the_check_out_day(): void
    {
        $this->booking();

        $this->actingAs($this->admin)->post('/dashboard/order/pay', [
            'room' => $this->room->id,
            'customer' => $this->stranger->c_id,
            'check_in' => '2031-05-12',
            'check_out' => '2031-05-14',
            'downPayment' => $this->room->price * 2,
        ]);

        $this->assertSame(2, Transaction::count());
    }
}
