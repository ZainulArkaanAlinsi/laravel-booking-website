<?php

namespace App\Console\Commands;

use App\Services\LiteApi;
use Illuminate\Console\Command;
use RuntimeException;

class CheckHotelProvider extends Command
{
    protected $signature = 'hotels:check {city=Bandung : City to sample}';

    protected $description = 'Check the hotel provider key and report coverage for one city. Never prints the key.';

    public function handle(LiteApi $api): int
    {
        if (! $api->configured()) {
            $this->error('LITEAPI_KEY is not set. Add it to .env, then run: php artisan config:clear');

            return self::FAILURE;
        }

        $city = (string) $this->argument('city');
        $from = now()->addDays(14)->toDateString();
        $to = now()->addDays(15)->toDateString();

        try {
            $cities = $api->cities();
            $hotels = $api->search($city, $from, $to, 2);
        } catch (RuntimeException $e) {
            // The previous exception carries the HTTP status, which is what a person needs.
            $this->error($e->getMessage() . ' ' . ($e->getPrevious()?->getCode() ?: ''));

            return self::FAILURE;
        }

        $this->info('Cities in Indonesia: ' . count($cities));
        $this->info("Hotels with rates in {$city}, {$from} to {$to} (first page): " . count($hotels));

        $this->table(['Hotel', 'Cheapest total (IDR)'], array_map(
            fn (array $hotel) => [$hotel['name'], number_format($hotel['offer']['price'], 0, ',', '.')],
            array_slice($hotels, 0, 5),
        ));

        if (! $cities || ! $hotels) {
            $this->warn('Empty result: try another city, or compare the response fields with app/Services/LiteApi.php.');
        }

        return self::SUCCESS;
    }
}
