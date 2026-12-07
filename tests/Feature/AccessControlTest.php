<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $victim;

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
        Storage::fake('public');

        $this->customer = User::where('username', 'Customer')->firstOrFail();
        $this->admin = User::where('is_admin', 1)->firstOrFail();
        $this->victim = User::create([
            'c_id' => Customer::create(['name' => 'Victim'])->id,
            'username' => 'victim',
            'password' => bcrypt('original'),
            'is_admin' => 0,
        ]);
    }

    /** Every /dashboard route, so a new one cannot be added unprotected. */
    private function assertDashboardClosed(callable $assert): void
    {
        $checked = 0;
        foreach (Route::getRoutes() as $route) {
            if (!str_starts_with($route->uri(), 'dashboard')) {
                continue;
            }
            // Bound parameters need real records, or binding answers 404 first.
            $uri = '/' . str_replace(
                ['{room}', '{user}', '{id}'],
                [Room::value('no'), $this->admin->username, '1'],
                $route->uri()
            );
            $assert($this->call($route->methods()[0], $uri), $uri);
            $checked++;
        }
        $this->assertGreaterThan(30, $checked);
    }

    public function test_guest_cannot_reach_any_dashboard_route(): void
    {
        $users = User::count();

        $this->assertDashboardClosed(fn ($response) => $response->assertRedirect('/login'));

        $this->assertSame($users, User::count());
    }

    public function test_customer_cannot_reach_any_dashboard_route(): void
    {
        $this->actingAs($this->customer);

        $this->assertDashboardClosed(fn ($response) => $response->assertNotFound());
    }

    public function test_admin_still_opens_the_dashboard(): void
    {
        $this->actingAs($this->admin)->get('/dashboard')->assertOk();
        $this->actingAs($this->admin)->get('/dashboard/data/room')->assertOk();
    }

    public function test_guest_cannot_change_any_account(): void
    {
        $this->post("/myaccount/{$this->victim->id}/update", [
            'newpassword' => 'hacked', 'confirmation' => 'hacked',
        ])->assertRedirect('/login');
        $this->post("/myaccount/{$this->victim->id}/delete-foto")->assertRedirect('/login');

        $this->assertTrue(Hash::check('original', $this->victim->fresh()->password));
    }

    public function test_customer_cannot_change_someone_else(): void
    {
        $this->victim->update(['image' => 'user-images/keep.jpg']);
        $this->actingAs($this->customer);

        $this->post("/myaccount/{$this->victim->id}/update", [
            'newpassword' => 'hacked', 'confirmation' => 'hacked',
        ])->assertNotFound();
        $this->post("/myaccount/{$this->victim->id}/delete-foto")->assertNotFound();
        $this->post('/myaccount/addimage', [
            'id' => $this->victim->id, 'image' => UploadedFile::fake()->image('a.jpg'),
        ])->assertNotFound();

        $this->assertTrue(Hash::check('original', $this->victim->fresh()->password));
        $this->assertSame('user-images/keep.jpg', $this->victim->fresh()->image);
    }

    public function test_customer_still_changes_own_password(): void
    {
        $this->actingAs($this->victim)->post("/myaccount/{$this->victim->id}/update", [
            'newpassword' => 'fresh-one', 'confirmation' => 'fresh-one',
        ])->assertRedirect('/myaccount');

        $this->assertTrue(Hash::check('fresh-one', $this->victim->fresh()->password));
    }

    public function test_login_is_rate_limited(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['username' => 'victim', 'password' => 'wrong']);
        }

        $this->post('/login', ['username' => 'victim', 'password' => 'wrong'])->assertStatus(429);
    }
}
