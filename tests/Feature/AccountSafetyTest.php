<?php

namespace Tests\Feature;

use App\Models\Customer;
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

    public function test_admin_manages_guests_but_cannot_delete_an_admin(): void
    {
        $this->actingAs($this->admin);

        $this->post('/dashboard/user/post', [
            'name' => 'Baru', 'username' => 'baru', 'email' => 'baru@example.com',
            'password' => 'cukup-panjang', 'is_admin' => 1,
        ])->assertRedirect('/dashboard/user');
        // A forged is_admin field is ignored.
        $this->assertEquals(0, User::where('username', 'baru')->firstOrFail()->is_admin);

        $this->get('/dashboard/user/other/edit')->assertOk()->assertSee('other@example.com');
        $this->post("/dashboard/user/{$this->admin->id}/delete")->assertNotFound();
        $this->post("/dashboard/user/{$this->other->id}/delete")->assertRedirect();
        $this->assertNull($this->other->fresh());
    }

    public function test_registration_needs_a_password_of_at_least_eight_characters(): void
    {
        $form = ['name' => 'Baru', 'username' => 'pendaftar'];

        $this->post('/register', $form + ['password' => 'pendek7', 'password_confirmation' => 'pendek7'])
            ->assertSessionHasErrors('password');
        $this->assertNull(User::where('username', 'pendaftar')->first());

        $this->post('/register', $form + ['password' => 'delapan8', 'password_confirmation' => 'delapan8'])
            ->assertSessionHasNoErrors();
        $this->assertNotNull(User::where('username', 'pendaftar')->first());
    }

    public function test_destructive_links_no_longer_work_with_get(): void
    {
        $this->actingAs($this->admin);

        $this->get("/dashboard/user/{$this->other->id}/delete")->assertStatus(405);
        $this->get("/myaccount/{$this->admin->id}/delete-foto")->assertStatus(405);

        $this->assertNotNull($this->other->fresh());
    }

    public function test_pages_render_under_the_new_brand(): void
    {
        foreach (['/', '/about', '/login', '/register', '/hotels'] as $url) {
            $this->get($url)->assertOk()->assertSee(config('hotel.name'));
        }

        $this->actingAs($this->guest);
        foreach (['/history', '/myaccount', '/myaccount/edit'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
