<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Read-only LiteAPI client: cities, hotel content and rates for Indonesia.
 */
class LiteApi
{
    private const COUNTRY = 'ID';

    private const MAX_HOTELS = 1000;

    // Islands people search by name but that the provider does not treat as a city: [latitude, longitude, radius in metres].
    private const AREAS = [
        'bali' => [-8.40, 115.19, 80000],
        'lombok' => [-8.57, 116.32, 70000],
    ];

    // Everyday names mapped to the provider's city names.
    private const ALIASES = [
        'jogja' => 'Yogyakarta',
        'jogjakarta' => 'Yogyakarta',
        'yogya' => 'Yogyakarta',
        'jakarta pusat' => 'Jakarta',
        'jakarta selatan' => 'Jakarta',
        'jakarta barat' => 'Jakarta',
        'jakarta timur' => 'Jakarta',
        'jakarta utara' => 'Jakarta',
    ];

    // Most rates are "package" rates that may not be shown, so ask for several per hotel.
    private const RATES_PER_HOTEL = 30;

    public function configured(): bool
    {
        return filled(config('services.liteapi.key'));
    }

    /** @return array<int, string> */
    public function cities(): array
    {
        return Cache::remember('liteapi.cities', now()->addDay(), function () {
            $cities = array_column($this->get('/data/cities', ['countryCode' => self::COUNTRY]), 'city');
            sort($cities);

            return $cities;
        });
    }

    /** Names offered in the search box: islands first, then the provider's cities. */
    public function destinations(): array
    {
        return array_values(array_unique(array_merge(array_map('ucfirst', array_keys(self::AREAS)), $this->cities())));
    }

    /**
     * Hotels of one city that have at least one bookable rate, cheapest first.
     */
    public function search(string $city, string $checkin, string $checkout, int $adults): array
    {
        // A short cache lets visitors page through results without a new provider call.
        $key = 'liteapi.search.v2.' . md5(implode('|', [mb_strtolower($city), $checkin, $checkout, $adults]));

        return Cache::remember($key, now()->addMinutes(5), fn () => $this->fetch($city, $checkin, $checkout, $adults));
    }

    private function fetch(string $city, string $checkin, string $checkout, int $adults): array
    {
        $name = mb_strtolower(trim(preg_replace('/\s+/', ' ', $city)));

        if (isset(self::AREAS[$name])) {
            [$latitude, $longitude, $radius] = self::AREAS[$name];
            $where = compact('latitude', 'longitude', 'radius');
        } else {
            $where = ['countryCode' => self::COUNTRY, 'cityName' => self::ALIASES[$name] ?? trim($city)];
        }

        $body = $this->rates($where + [
            'includeHotelData' => true,
            'maxRatesPerHotel' => self::RATES_PER_HOTEL,
            'limit' => self::MAX_HOTELS,
        ], $checkin, $checkout, $adults);

        $hotels = collect($body['hotels'] ?? [])->keyBy('id');

        return collect($body['data'] ?? [])
            ->map(function (array $result) use ($hotels) {
                $offers = $this->offers($result);
                $hotel = $hotels->get($result['hotelId'] ?? null);

                if (! $offers || ! $hotel) {
                    return null;
                }

                // Keep only what the list shows, so the cached result stays small.
                return Arr::only($hotel, ['id', 'name', 'address', 'main_photo', 'rating', 'stars', 'review_count'])
                    + ['offer' => Arr::except($offers[0], 'offer_id')];
            })
            ->filter()
            ->sortBy('offer.price')
            ->values()
            ->all();
    }

    public function hotel(string $id): array
    {
        // Name, photos and facilities rarely change; prices come from hotelOffers.
        // Empty answers are not cached, so a missing hotel is asked again later.
        $key = 'liteapi.hotel.' . md5($id);
        $hotel = Cache::get($key);

        if (! is_array($hotel)) {
            $hotel = $this->get('/data/hotel', ['hotelId' => $id]);

            if (! empty($hotel['name'])) {
                Cache::put($key, $hotel, now()->addDay());
            }
        }

        return $hotel;
    }

    public function hotelOffers(string $id, string $checkin, string $checkout, int $adults): array
    {
        $body = $this->rates(['hotelIds' => [$id], 'maxRatesPerHotel' => self::RATES_PER_HOTEL], $checkin, $checkout, $adults);

        return $this->offers($body['data'][0] ?? []);
    }

    private function rates(array $where, string $checkin, string $checkout, int $adults): array
    {
        return $this->send(fn (PendingRequest $http) => $http->post('/hotels/rates', $where + [
            'checkin' => $checkin,
            'checkout' => $checkout,
            'currency' => config('services.liteapi.currency'),
            'guestNationality' => self::COUNTRY,
            'occupancies' => [['adults' => $adults]],
            'timeout' => 10,
        ]));
    }

    /** Booking is only open with a sandbox key: no real payment is collected yet. */
    public function bookingEnabled(): bool
    {
        return str_starts_with((string) config('services.liteapi.key'), 'sand');
    }

    public function prebook(string $offerId): array
    {
        return $this->send(
            fn (PendingRequest $http) => $http->post('/rates/prebook', ['offerId' => $offerId, 'usePaymentSdk' => false]),
            'book_url',
        )['data'] ?? [];
    }

    public function book(string $prebookId, string $reference, array $guest): array
    {
        $person = ['firstName' => $guest['first_name'], 'lastName' => $guest['last_name'], 'email' => $guest['email']];

        return $this->send(fn (PendingRequest $http) => $http->post('/rates/book', [
            'prebookId' => $prebookId,
            'clientReference' => $reference,
            'holder' => $person + ['phone' => $guest['phone']],
            'guests' => [['occupancyNumber' => 1] + $person],
            // Sandbox simulation: no card is collected and nothing is charged.
            'payment' => ['method' => 'ACC_CREDIT_CARD'],
        ]), 'book_url')['data'] ?? [];
    }

    public function cancel(string $bookingId): array
    {
        return $this->send(fn (PendingRequest $http) => $http->put('/bookings/' . rawurlencode($bookingId)), 'book_url')['data'] ?? [];
    }

    public function findBooking(string $reference): ?array
    {
        $body = $this->send(fn (PendingRequest $http) => $http->get('/bookings', ['clientReference' => $reference]), 'book_url');

        return $body['data'][0] ?? null;
    }

    /**
     * Flatten one hotel result into offers, cheapest first.
     *
     * Provider terms: no public price below suggestedSellingPrice, and no
     * stand-alone display of "package" rates.
     */
    private function offers(array $result): array
    {
        $offers = [];

        foreach ($result['roomTypes'] ?? [] as $roomType) {
            $floor = (float) ($roomType['suggestedSellingPrice']['amount'] ?? 0);

            foreach ($roomType['rates'] ?? [] as $rate) {
                $total = $rate['retailRate']['total'][0]['amount'] ?? null;

                if ($total === null || ($rate['rateType'] ?? $roomType['rateType'] ?? null) === 'package') {
                    continue;
                }

                $offers[] = [
                    'offer_id' => $roomType['offerId'] ?? null,
                    'name' => $rate['name'] ?? 'Kamar',
                    'board' => $rate['boardName'] ?? null,
                    'price' => max((float) $total, $floor),
                    'currency' => $rate['retailRate']['total'][0]['currency'] ?? config('services.liteapi.currency'),
                    'refundable' => ($rate['cancellationPolicies']['refundableTag'] ?? null) === 'RFN',
                    // Charges the guest still pays on top, usually at the property.
                    'extras' => collect($rate['retailRate']['taxesAndFees'] ?? [])
                        ->where('included', false)
                        ->sum('amount'),
                ];
            }
        }

        usort($offers, fn (array $a, array $b) => $a['price'] <=> $b['price']);

        return $offers;
    }

    private function get(string $path, array $query): array
    {
        return $this->send(fn (PendingRequest $http) => $http->get($path, $query))['data'] ?? [];
    }

    private function send(callable $call, string $host = 'url'): array
    {
        if (! $this->configured()) {
            throw new RuntimeException('LITEAPI_KEY is not set.');
        }

        // Leave PHP more time than the HTTP client, so a slow provider ends in a
        // readable message instead of a fatal "maximum execution time" error.
        set_time_limit(90);

        $http = Http::baseUrl(config('services.liteapi.' . $host))
            ->withHeaders(['X-API-Key' => config('services.liteapi.key')])
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(25);

        try {
            return $call($http)->throw()->json() ?? [];
        } catch (ConnectionException | RequestException $e) {
            throw new RuntimeException('Hotel provider request failed.', 0, $e);
        }
    }
}
