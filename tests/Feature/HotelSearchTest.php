<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelSearchTest extends TestCase
{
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
