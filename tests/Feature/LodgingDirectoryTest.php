<?php

namespace Tests\Feature;

use App\Models\Lodging;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LodgingDirectoryTest extends TestCase
{
    use RefreshDatabase;

    private string $file;

    public function createApplication()
    {
        $app = parent::createApplication();
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.url', null);
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('services.liteapi.key', null);
        $app['config']->set('cache.default', 'array');

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::preventStrayRequests();
        $this->file = tempnam(sys_get_temp_dir(), 'lodgings') . '.csv.gz';
        file_put_contents($this->file, gzencode(implode("\n", [
            'ref,name,kind,place,lat,lon,address,phone,website,stars',
            'node/1,Hotel Kawung,hotel,Ubud,-8.5069,115.2625,Jalan Raya Ubud 1,+62 361 000,https://example.com,4',
            'way/2,"Rumah Tenun, Homestay",guest_house,Ubud,-8.51,115.26,,,,',
            'node/3,Pantai Resort,resort,Kuta,-8.72,115.17,,,javascript:alert(1),9',
            'node/4,,hotel,Ubud,-8.5,115.2,,,,',
            'node/5,Hotel Luar Negeri,hotel,Ubud,48.85,2.35,,,,',
            'node/6,Hotel Aneh,castle,Ubud,-8.5,115.2,,,,',
            'node/1,Hotel Kawung Baru,hotel,Ubud,-8.5069,115.2625,,,,5',
        ])));
    }

    protected function tearDown(): void
    {
        @unlink($this->file);
        parent::tearDown();
    }

    public function test_import_keeps_valid_rows_and_replaces_old_data(): void
    {
        Lodging::create(['ref' => 'node/99', 'name' => 'Lama', 'kind' => 'hotel', 'place' => 'Lama', 'place_key' => 'lama', 'lat' => -6, 'lon' => 106]);

        $this->artisan('lodgings:import', ['path' => $this->file])
            ->expectsOutputToContain('skipped 3 invalid rows')
            ->assertSuccessful();

        $this->assertSame(['node/1', 'node/3', 'way/2'], Lodging::orderBy('ref')->pluck('ref')->all());
        $this->assertSame('Hotel Kawung Baru', Lodging::firstWhere('ref', 'node/1')->name);
        $this->assertNull(Lodging::firstWhere('ref', 'node/3')->stars);
        $this->assertNull(Lodging::firstWhere('ref', 'node/3')->websiteUrl());

        $this->artisan('lodgings:import', ['path' => $this->file, '--if-empty' => true])
            ->expectsOutputToContain('already loaded')
            ->assertSuccessful();
    }

    public function test_import_rejects_a_file_with_other_columns(): void
    {
        file_put_contents($this->file, gzencode("id,name\n1,x"));

        $this->artisan('lodgings:import', ['path' => $this->file])->assertFailed();
    }

    public function test_directory_filters_by_place_and_kind_without_the_hotel_provider(): void
    {
        $this->artisan('lodgings:import', ['path' => $this->file]);

        $this->get('/penginapan?place=ubud')
            ->assertOk()
            ->assertSee('Penginapan di Ubud')
            ->assertSee('Hotel Kawung Baru')
            ->assertSee('Rumah Tenun, Homestay')
            ->assertDontSee('Pantai Resort')
            ->assertSee('https://www.openstreetmap.org/way/2', false)
            ->assertSee('kontributor OpenStreetMap');

        $this->get('/penginapan?place=Ubud&kind=guest_house')
            ->assertOk()
            ->assertSee('Rumah Tenun, Homestay')
            ->assertDontSee('Hotel Kawung Baru');

        $this->get('/penginapan?q=resort')->assertOk()->assertSee('Pantai Resort')->assertDontSee('Rumah Tenun');
        $this->get('/penginapan?kind=castle')->assertSessionHasErrors('kind');
    }

    public function test_hotel_search_and_home_point_to_the_directory(): void
    {
        $this->artisan('lodgings:import', ['path' => $this->file]);

        $this->get('/')->assertOk()->assertSee('3 penginapan se-Indonesia');

        $this->get('/hotels?' . http_build_query([
            'city' => 'Ubud', 'from' => now()->addDays(10)->toDateString(), 'to' => now()->addDays(11)->toDateString(), 'adults' => 2,
        ]))->assertOk()
            ->assertSee('Penginapan lain di Ubud')
            ->assertSee('Lihat semua 2');
    }

    public function test_case_study_and_identity_render(): void
    {
        $this->get('/studi-kasus')->assertOk()->assertSee('Studi kasus Booking Aja')->assertSee('Use case');
        $this->get('/')->assertSee(config('hotel.tagline'))->assertSee('Paris van Java');
    }
}
