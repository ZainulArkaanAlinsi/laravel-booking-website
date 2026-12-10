<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelSearchTest extends TestCase
{
    // The results page also reads the lodging directory.
    use RefreshDatabase;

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

        $this->withoutVite();
        Http::preventStrayRequests();
    }

    private function query(array $override = []): string
    {
        return http_build_query($override + [
            'city' => 'Bandung',
            'from' => now()->addDays(10)->toDateString(),
            'to' => now()->addDays(12)->toDateString(),
            'adults' => 2,
        ]);
    }

    private function rate(float $total, array $extra = []): array
    {
        return $extra + [
            'name' => 'Deluxe',
            'boardName' => 'Room Only',
            'retailRate' => [
                'total' => [['amount' => $total, 'currency' => 'IDR']],
                'taxesAndFees' => [['included' => false, 'amount' => 25000], ['included' => true, 'amount' => 999]],
            ],
            'cancellationPolicies' => ['refundableTag' => 'RFN'],
        ];
    }

    private function fakeProvider(array $roomTypes): void
    {
        Http::fake([
            '*/data/cities*' => Http::response(['data' => [['city' => 'Bandung']]]),
            '*/data/hotel?*' => Http::response(['data' => [
                'name' => 'Hotel Contoh',
                'address' => 'Jalan Uji',
                'hotelDescription' => '<p>Dekat <script>alert(1)</script> stasiun</p>',
            ]]),
            '*/hotels/rates' => Http::response([
                'data' => [['hotelId' => 'lp1', 'roomTypes' => $roomTypes]],
                'hotels' => [['id' => 'lp1', 'name' => 'Hotel Contoh', 'address' => 'Jalan Uji']],
            ]),
        ]);
    }

    public function test_search_lists_hotels_with_the_cheapest_allowed_price(): void
    {
        $this->fakeProvider([
            ['rates' => [$this->rate(900000), $this->rate(100000, ['rateType' => 'package'])]],
            ['suggestedSellingPrice' => ['amount' => 750000], 'rates' => [$this->rate(700000)]],
        ]);

        $this->get('/hotels?' . $this->query())
            ->assertOk()
            ->assertSee('Hotel Contoh')
            ->assertSee('Rp 750.000')
            ->assertDontSee('Rp 100.000')
            ->assertDontSee('Rp 700.000');

        Http::assertSent(fn ($request) => $request->hasHeader('X-API-Key', 'sandbox_test'));
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/hotels/rates')
            && $request['countryCode'] === 'ID'
            && $request['cityName'] === 'Bandung'
            && $request['currency'] === 'IDR'
            && $request['occupancies'] === [['adults' => 2]]);
    }

    public function test_hotel_details_are_reused_but_prices_are_asked_each_time(): void
    {
        $this->fakeProvider([['rates' => [$this->rate(500000)]]]);

        $this->get('/hotels/lp1?' . $this->query())->assertOk()->assertSee('Hotel Contoh');
        $this->get('/hotels/lp1?' . $this->query())->assertOk()->assertSee('Hotel Contoh');

        $details = collect(Http::recorded())->filter(fn ($pair) => str_contains($pair[0]->url(), '/data/hotel?'));
        $rates = collect(Http::recorded())->filter(fn ($pair) => str_ends_with($pair[0]->url(), '/hotels/rates'));
        $this->assertCount(1, $details);
        $this->assertCount(2, $rates);
    }

    public function test_long_results_are_paged_from_one_provider_call(): void
    {
        $data = $hotels = [];
        foreach (range(1, 25) as $i) {
            $data[] = ['hotelId' => "h$i", 'roomTypes' => [['rates' => [$this->rate(100000 + $i)]]]];
            $hotels[] = ['id' => "h$i", 'name' => "Penginapan nomor $i."];
        }
        Http::fake([
            '*/data/cities*' => Http::response(['data' => [['city' => 'Bandung']]]),
            '*/hotels/rates' => Http::response(compact('data', 'hotels')),
        ]);

        $this->get('/hotels?' . $this->query())->assertSee('25 hotel di Bandung')->assertSee('nomor 20.')->assertDontSee('nomor 21.');
        $this->get('/hotels?' . $this->query() . '&page=2')->assertSee('nomor 21.')->assertSee('nomor 25.');

        Http::assertSentCount(2); // cities once, rates once
    }

    public function test_results_can_be_filtered_and_sorted(): void
    {
        $data = $hotels = [];
        foreach ([['murah', 100000, 2, 9.5], ['sedang', 500000, 4, 7.0], ['mewah', 900000, 5, 8.0]] as [$id, $price, $stars, $rating]) {
            $data[] = ['hotelId' => $id, 'roomTypes' => [['rates' => [$this->rate($price)]]]];
            $hotels[] = ['id' => $id, 'name' => "Inap $id", 'stars' => $stars, 'rating' => $rating];
        }
        Http::fake([
            '*/data/cities*' => Http::response(['data' => [['city' => 'Bandung']]]),
            '*/hotels/rates' => Http::response(compact('data', 'hotels')),
        ]);
        $url = '/hotels?' . $this->query();

        $this->get($url . '&stars=4&max_price=600000')->assertSee('Inap sedang')->assertDontSee('Inap murah')->assertDontSee('Inap mewah');
        $this->get($url . '&q=MEWAH')->assertSee('Inap mewah')->assertDontSee('Inap sedang');
        $this->get($url . '&sort=price_desc')->assertSeeInOrder(['Inap mewah', 'Inap sedang', 'Inap murah']);
        $this->get($url . '&sort=rating')->assertSeeInOrder(['Inap murah', 'Inap mewah', 'Inap sedang']);
        $this->get($url . '&q=tidakada')->assertSee('Tidak ada yang cocok dengan saringan');
        $this->get($url . '&sort=acak')->assertSessionHasErrors('sort');
    }

    public function test_front_page_is_the_marketplace_when_a_key_is_set(): void
    {
        Http::fake(['*/data/cities*' => Http::response(['data' => [['city' => 'Bandung']]])]);

        $this->get('/')->assertOk()->assertSee('Mau menginap')->assertSee('Tujuan populer');

        Http::assertSentCount(1);
    }

    public function test_home_picks_show_well_reviewed_hotels_only(): void
    {
        $data = $hotels = [];
        foreach ([['a', 9.1, 80], ['b', 9.9, 2], ['c', 8.0, 40]] as [$id, $rating, $reviews]) {
            $data[] = ['hotelId' => $id, 'roomTypes' => [['rates' => [$this->rate(400000)]]]];
            $hotels[] = ['id' => $id, 'name' => "Pilihan $id.", 'rating' => $rating, 'review_count' => $reviews, 'main_photo' => 'https://example.com/a.jpg'];
        }
        Http::fake(['*/hotels/rates' => Http::response(compact('data', 'hotels'))]);

        $this->get('/picks/Bandung')->assertOk()->assertSeeInOrder(['Pilihan a.', 'Pilihan c.'])->assertDontSee('Pilihan b.');
        $this->get('/picks/Atlantis')->assertNotFound();
    }

    public function test_islands_and_nicknames_are_understood(): void
    {
        $this->fakeProvider([['rates' => [$this->rate(500000)]]]);

        $this->get('/hotels?' . $this->query(['city' => 'Bali']))->assertSee('Hotel Contoh');
        $this->get('/hotels?' . $this->query(['city' => '  Jogja ']))->assertSee('Hotel Contoh');

        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/hotels/rates')
            && isset($r['latitude'], $r['radius']) && ! isset($r['cityName']));
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/hotels/rates')
            && ($r['cityName'] ?? null) === 'Yogyakarta');
    }

    public function test_detail_shows_offers_and_extra_fees_without_provider_markup(): void
    {
        $this->fakeProvider([['rates' => [$this->rate(500000)]]]);

        $this->get('/hotels/lp1?' . $this->query())
            ->assertOk()
            ->assertSee('Rp 500.000')
            ->assertSee('+ Rp 25.000 dibayar terpisah')
            ->assertSee('stasiun')
            ->assertDontSee('<script>alert', false);
    }

    public function test_hotels_can_be_saved_shared_and_remembered(): void
    {
        $this->fakeProvider([['rates' => [$this->rate(500000)]]]);

        // Cards and the detail page carry what the browser stores; nothing personal is sent back.
        $this->get('/hotels?' . $this->query())->assertOk()
            ->assertSee('class="fav"', false)
            ->assertSee('Simpan Hotel Contoh');

        $this->get('/hotels/lp1?' . $this->query())->assertOk()
            ->assertSee('data-seen=', false)
            ->assertSee('data-share="Hotel Contoh"', false)
            ->assertSee('&quot;url&quot;:&quot;\\/hotels\\/lp1?', false);

        $this->get('/disimpan')->assertOk()->assertSee('Belum ada yang disimpan');
        $this->get('/')->assertOk()->assertSee('id="intro"', false)->assertSee('Terakhir kamu lihat');
    }

    public function test_invalid_dates_never_reach_the_provider(): void
    {
        Http::fake();

        $this->get('/hotels?' . $this->query(['to' => now()->toDateString()]))->assertSessionHasErrors('to');

        Http::assertNothingSent();
    }

    public function test_provider_failure_is_reported_politely(): void
    {
        Http::fake(['*' => Http::response([], 500)]);

        $this->get('/hotels?' . $this->query())->assertOk()->assertSee('sedang tidak bisa diambil');
    }

    public function test_check_command_reports_coverage_without_printing_the_key(): void
    {
        $this->fakeProvider([['rates' => [$this->rate(500000)]]]);

        $this->artisan('hotels:check', ['city' => 'Bandung'])
            ->expectsOutputToContain('Cities in Indonesia: 1')
            ->doesntExpectOutputToContain('sandbox_test')
            ->assertExitCode(0);
    }

    public function test_check_command_fails_without_a_key(): void
    {
        config(['services.liteapi.key' => null]);

        $this->artisan('hotels:check')->assertExitCode(1);
    }

    public function test_without_a_key_nothing_is_called(): void
    {
        config(['services.liteapi.key' => null]);
        Http::fake();

        $this->get('/hotels')->assertOk()->assertSee('belum aktif');
        $this->get('/hotels/lp1')->assertNotFound();

        Http::assertNothingSent();
    }
}
