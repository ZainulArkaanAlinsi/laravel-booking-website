<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** One lodging from the OpenStreetMap directory snapshot. Read only, not bookable. */
class Lodging extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = ['lat' => 'float', 'lon' => 'float', 'stars' => 'integer'];

    public const KINDS = [
        'hotel' => 'Hotel',
        'resort' => 'Resor',
        'guest_house' => 'Guest house & homestay',
        'chalet' => 'Vila & pondok',
        'apartment' => 'Apartemen',
        'hostel' => 'Hostel',
        'motel' => 'Motel',
    ];

    /** Island groups, in the order they are shown, with a colour and a drawn motif. */
    public const REGIONS = [
        'sumatera' => ['Sumatera', '#0f766e', 'city'],
        'jawa' => ['Jawa', '#b7791f', 'temple'],
        'bali-nusa' => ['Bali & Nusa Tenggara', '#e4572e', 'sea'],
        'kalimantan' => ['Kalimantan', '#2f8f6b', 'mountain'],
        'sulawesi' => ['Sulawesi', '#3159a6', 'sea'],
        'maluku-papua' => ['Maluku & Papua', '#6b3f1d', 'mountain'],
    ];

    /**
     * Island group of a coordinate. A rough split by latitude and longitude,
     * good enough to browse by, not an administrative boundary.
     */
    public static function regionOf(float $lat, float $lon): string
    {
        return match (true) {
            $lat < -7.8 && $lon >= 114.42 && $lon < 125.7 => 'bali-nusa',
            $lon < 114.42 && ($lat < -5.95 || ($lon > 106.3 && $lat < -5.5)) => 'jawa',
            $lat < -5.5 && $lon < 116 => 'jawa',
            $lon < 108.8 => 'sumatera',
            $lon < 118.85 && $lat > -4.6 => 'kalimantan',
            $lon < 118.85 => 'bali-nusa',
            $lon < 125.7 => 'sulawesi',
            default => 'maluku-papua',
        };
    }

    /**
     * Counts for the home page: per island group (with its busiest places),
     * per kind, the busiest places overall, and the number of places.
     */
    public static function overview(): array
    {
        return Cache::remember('lodgings.overview', now()->addDay(), function () {
            $regions = array_map(fn () => ['total' => 0, 'places' => []], self::REGIONS);

            foreach (self::query()->select(['lat', 'lon', 'place'])->cursor() as $row) {
                $key = self::regionOf($row->lat, $row->lon);
                $regions[$key]['total']++;
                $regions[$key]['places'][$row->place] = ($regions[$key]['places'][$row->place] ?? 0) + 1;
            }

            foreach ($regions as &$region) {
                arsort($region['places']);
                $region['places'] = array_slice($region['places'], 0, 3, true);
            }

            return [
                'regions' => $regions,
                'kinds' => self::query()->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind')->all(),
                'top' => self::query()->selectRaw('place, count(*) as total')->groupBy('place')->orderByDesc('total')->limit(12)->pluck('total', 'place')->all(),
                'places' => self::query()->distinct()->count('place_key'),
            ];
        });
    }

    public static function placeKey(string $place): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $place)));
    }

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }

    public function mapUrl(): string
    {
        return 'https://www.openstreetmap.org/' . $this->ref;
    }

    public function websiteUrl(): ?string
    {
        return $this->website && preg_match('~^https?://~i', $this->website) ? $this->website : null;
    }
}
