<?php

namespace App\Http\Controllers;

use App\Services\LiteApi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use RuntimeException;

class HotelSearchController extends Controller
{
    private const PER_PAGE = 20;

    public function index(Request $request, LiteApi $api)
    {
        $search = $this->search($request, ['city' => ['required', 'string', 'max:80']]);
        $cities = $hotels = [];
        $failed = false;

        if ($api->configured()) {
            try {
                $cities = $api->cities();

                if ($search) {
                    $hotels = $api->search($search['city'], $search['from'], $search['to'], (int) $search['adults']);
                }
            } catch (RuntimeException $e) {
                report($e);
                $failed = true;
            }
        }

        $page = LengthAwarePaginator::resolveCurrentPage();
        $hotels = new LengthAwarePaginator(
            array_slice($hotels, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
            count($hotels),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->only('city', 'from', 'to', 'adults')],
        );

        return view('hotels.index', compact('search', 'cities', 'hotels', 'failed') + [
            'configured' => $api->configured(),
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

        return view('hotels.show', compact('hotel', 'offers', 'search', 'failed', 'id'));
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
