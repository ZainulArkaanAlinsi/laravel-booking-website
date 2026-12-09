<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
