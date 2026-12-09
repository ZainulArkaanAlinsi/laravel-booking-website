<?php

namespace App\Http\Controllers;

use App\Models\Lodging;
use App\Services\LiteApi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;

class HotelSearchController extends Controller
{
    private const PER_PAGE = 20;

    // Destination => region shown under it.
    private const POPULAR = [
        'Bali' => 'Satu pulau', 'Jakarta' => 'DKI Jakarta', 'Bandung' => 'Jawa Barat', 'Yogyakarta' => 'DI Yogyakarta',
        'Surabaya' => 'Jawa Timur', 'Lombok' => 'Satu pulau', 'Bogor' => 'Jawa Barat', 'Malang' => 'Jawa Timur',
        'Semarang' => 'Jawa Tengah', 'Medan' => 'Sumatera Utara', 'Makassar' => 'Sulawesi Selatan', 'Labuan Bajo' => 'Nusa Tenggara Timur',
    ];

    public function home(LiteApi $api)
    {
        $cities = [];

        if ($api->configured()) {
            try {
                $cities = $api->destinations();
            } catch (RuntimeException $e) {
                report($e);
            }
        }

        return view('hotels.home', compact('cities') + [
            'configured' => $api->configured(),
            'popular' => self::POPULAR,
            'lodgingTotal' => Cache::remember('lodgings.total', now()->addHour(), fn () => Lodging::count()),
            'overview' => Lodging::overview(),
            'stay' => ['from' => today()->addDays(14)->toDateString(), 'to' => today()->addDays(15)->toDateString(), 'adults' => 2],
        ]);
    }

    /** Home page rail, loaded after the page so a slow provider never blocks it. */
    public function picks(LiteApi $api, string $city)
    {
        abort_unless($api->configured(), 404);

        $stayQuery = ['from' => today()->addDays(7)->toDateString(), 'to' => today()->addDays(8)->toDateString(), 'adults' => 2];

        try {
            $hotels = $api->search($city, $stayQuery['from'], $stayQuery['to'], 2);
        } catch (RuntimeException $e) {
            report($e);
            $hotels = [];
        }

        // Best rated among hotels with a photo and enough reviews to mean something.
        $hotels = collect($hotels)
            ->filter(fn ($h) => ! empty($h['main_photo']) && ($h['review_count'] ?? 0) >= 20)
            ->sortByDesc(fn ($h) => $h['rating'] ?? 0)
            ->take(8)
            ->values();

        return view('hotels.picks', compact('hotels', 'stayQuery', 'city'));
    }

    public function index(Request $request, LiteApi $api)
    {
        $search = $this->search($request, ['city' => ['required', 'string', 'max:80']]);
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'stars' => ['nullable', 'integer', 'between:2,5'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:price,price_desc,rating'],
        ]);
        $cities = $hotels = [];
        $failed = false;

        if ($api->configured()) {
            try {
                $cities = $api->destinations();

                if ($search) {
                    $hotels = $api->search($search['city'], $search['from'], $search['to'], (int) $search['adults']);
                }
            } catch (RuntimeException $e) {
                report($e);
                $failed = true;
            }
        }

        $available = count($hotels);
        $hotels = $this->filter($hotels, $filters);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $hotels = new LengthAwarePaginator(
            array_slice($hotels, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            count($hotels),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->except('page')],
        );

        // Lodgings from the directory that the provider may not list.
        $directory = $search ? Lodging::where('place_key', Lodging::placeKey($search['city'])) : null;

        return view('hotels.index', compact('search', 'cities', 'hotels', 'failed', 'filters', 'available') + [
            'configured' => $api->configured(),
            'nearby' => $directory ? (clone $directory)->orderByRaw('stars is null, stars desc')->orderBy('name')->limit(6)->get() : collect(),
            'nearbyTotal' => $directory ? $directory->count() : 0,
        ]);
    }

    public function show(Request $request, LiteApi $api, string $id)
    {
        abort_unless($api->configured(), 404);

        $search = $this->search($request);
        $offers = [];
        $failed = false;

        try {
            $hotel = $api->hotel($id);

            if ($search) {
                $offers = $api->hotelOffers($id, $search['from'], $search['to'], (int) $search['adults']);
            }
        } catch (RuntimeException $e) {
            report($e);
            $hotel = $hotel ?? [];
            $failed = true;
        }

        abort_if(! $failed && empty($hotel['name']), 404);

        // Remember each bookable offer on the server; the page only gets a random key.
        if ($search && $api->bookingEnabled()) {
            foreach ($offers as $index => $offer) {
                if (empty($offer['offer_id'])) {
                    continue;
                }

                $offers[$index]['key'] = Str::random(40);
                Cache::put('hotel.offer.' . $offers[$index]['key'], $offer + [
                    'hotel_id' => $id,
                    'hotel_name' => $hotel['name'],
                    'hotel_address' => Str::limit(collect([$hotel['address'] ?? null, $hotel['city'] ?? null])->filter()->implode(', '), 250, ''),
                    'hotel_phone' => Str::limit((string) ($hotel['phone'] ?? ''), 40, '') ?: null,
                    'checkin_time' => Str::limit((string) ($hotel['checkinCheckoutTimes']['checkin_start'] ?? ''), 20, '') ?: null,
                    'checkout_time' => Str::limit((string) ($hotel['checkinCheckoutTimes']['checkout'] ?? ''), 20, '') ?: null,
                    'from' => $search['from'],
                    'to' => $search['to'],
                    'adults' => (int) $search['adults'],
                ], now()->addMinutes(20));
            }
        }

        return view('hotels.show', compact('hotel', 'offers', 'search', 'failed', 'id'));
    }

    private function filter(array $hotels, array $filters): array
    {
        $name = trim($filters['q'] ?? '');

        return collect($hotels)
            ->when($name !== '', fn ($list) => $list->filter(fn ($h) => mb_stripos($h['name'] ?? '', $name) !== false))
            ->when($filters['stars'] ?? null, fn ($list, $stars) => $list->filter(fn ($h) => ($h['stars'] ?? 0) >= $stars))
            ->when($filters['max_price'] ?? null, fn ($list, $max) => $list->filter(fn ($h) => $h['offer']['price'] <= $max))
            ->pipe(fn ($list) => match ($filters['sort'] ?? 'price') {
                'price_desc' => $list->sortByDesc('offer.price'),
                'rating' => $list->sortByDesc(fn ($h) => $h['rating'] ?? 0),
                default => $list->sortBy('offer.price'),
            })
            ->values()
            ->all();
    }

    /** Validated search values, or null when the visitor has not searched yet. */
    private function search(Request $request, array $extra = []): ?array
    {
        if (! $request->filled('from')) {
            return null;
        }

        return $request->validate($extra + [
            'from' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'to' => ['required', 'date_format:Y-m-d', 'after:from'],
            'adults' => ['required', 'integer', 'between:1,8'],
        ]);
    }
}
