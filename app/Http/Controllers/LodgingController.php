<?php

namespace App\Http\Controllers;

use App\Models\Lodging;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

/** Browse the OpenStreetMap lodging directory. Works without the hotel provider. */
class LodgingController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'place' => ['nullable', 'string', 'max:80'],
            'kind' => ['nullable', Rule::in(array_keys(Lodging::KINDS))],
            'q' => ['nullable', 'string', 'max:80'],
        ]);

        $place = isset($filters['place']) ? Lodging::placeKey($filters['place']) : null;
        $base = Lodging::query()
            ->when($place, fn ($q) => $q->where('place_key', $place))
            ->when($filters['q'] ?? null, fn ($q, $text) => $q->where('name', 'like', '%' . addcslashes($text, '%_\\') . '%'));

        $kinds = (clone $base)->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind');
        $lodgings = (clone $base)
            ->when($filters['kind'] ?? null, fn ($q, $kind) => $q->where('kind', $kind))
            ->orderByRaw('stars is null, stars desc')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        return view('lodgings.index', compact('lodgings', 'kinds', 'filters') + [
            'places' => $this->places(),
            'total' => Cache::remember('lodgings.total', now()->addHour(), fn () => Lodging::count()),
        ]);
    }

    /** Places with the most lodgings, for suggestions. */
    private function places(): array
    {
        return Cache::remember('lodgings.places', now()->addHour(), fn () => Lodging::query()
            ->selectRaw('place, count(*) as total')
            ->groupBy('place')
            ->orderByDesc('total')
            ->limit(300)
            ->pluck('place')
            ->all());
    }
}
