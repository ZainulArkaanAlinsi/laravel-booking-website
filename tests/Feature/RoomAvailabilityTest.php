<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private Room $room;

    private Room $otherRoom;

    private User $user;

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
        Transaction::query()->delete();

        $this->user = User::where('username', 'Customer')->firstOrFail();
        [$this->room, $this->otherRoom] = Room::orderBy('id')->take(2)->get()->all();

        // The booked stay: 10 to 12 May 2031.
        $this->book($this->room, '2031-05-10', '2031-05-12');
    }

    private function book(Room $room, string $from, string $to): void
    {
        Transaction::create([
            'room_id' => $room->id,
            'c_id' => $this->user->c_id,
            'check_in' => $from,
            'check_out' => $to,
            'status' => 'Reservation',
        ]);
    }

    private function openOrder(Room $room, string $from, string $to)
    {
        return $this->actingAs($this->user)
            ->from('/rooms/' . $room->no)
            ->post('/order', ['room' => $room->id, 'from' => $from, 'to' => $to]);
    }

    public static function overlappingStays(): array
    {
        return [
            'same dates' => ['2031-05-10', '2031-05-12'],
            'starts inside' => ['2031-05-11', '2031-05-14'],
            'ends inside' => ['2031-05-08', '2031-05-11'],
            'covers it' => ['2031-05-08', '2031-05-15'],
        ];
    }

    public static function freeStays(): array
    {
        return [
            'long before' => ['2031-04-01', '2031-04-03'],
            'long after' => ['2031-07-01', '2031-07-03'],
            'ends on check-in day' => ['2031-05-08', '2031-05-10'],
            'starts on check-out day' => ['2031-05-12', '2031-05-14'],
        ];
    }

    /** @dataProvider overlappingStays */
    public function test_overlapping_stay_is_rejected(string $from, string $to): void
    {
        $this->openOrder($this->room, $from, $to)->assertRedirect('/rooms/' . $this->room->no);
    }

    /** @dataProvider freeStays */
    public function test_free_stay_opens_the_order_page(string $from, string $to): void
    {
        $this->openOrder($this->room, $from, $to)->assertOk()->assertViewIs('frontend.order');
    }

    public function test_booking_on_one_room_does_not_block_another(): void
    {
        $this->openOrder($this->otherRoom, '2031-05-10', '2031-05-12')
            ->assertOk()
            ->assertViewIs('frontend.order');
    }

    public function test_search_excludes_only_rooms_booked_for_those_dates(): void
    {
        $this->book($this->otherRoom, '2031-01-01', '2031-01-03');

        $response = $this->get('/rooms?from=2031-05-11&to=2031-05-13&count=1')->assertOk();

        $this->assertSame(Room::count() - 1, $response->viewData('roomsCount'));
    }

    public function test_final_submit_rejects_an_overlapping_stay(): void
    {
        $this->actingAs($this->user)
            ->from('/rooms/' . $this->room->no)
            ->post('/order/post', [
                'room' => $this->room->id,
                'customer' => $this->user->c_id,
                'check_in' => '2031-05-11',
                'check_out' => '2031-05-13',
            ])
            ->assertRedirect('/rooms/' . $this->room->no);

        $this->assertSame(1, Transaction::count());
    }
}
