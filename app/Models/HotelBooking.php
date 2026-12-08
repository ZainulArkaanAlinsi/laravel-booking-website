<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A hotel stay booked through the provider (separate from the own-room Transaction flow). */
class HotelBooking extends Model
{
    public const PROCESSING = 'PROCESSING';

    public const CONFIRMED = 'CONFIRMED';

    public const CANCELLED = 'CANCELLED';

    public const FAILED = 'FAILED';

    // The provider may or may not have made the booking. Never book again blindly.
    public const UNKNOWN = 'UNKNOWN';

    public const LABELS = [
        self::PROCESSING => 'Sedang diproses',
        self::CONFIRMED => 'Terkonfirmasi',
        self::CANCELLED => 'Dibatalkan',
        self::FAILED => 'Gagal',
        self::UNKNOWN => 'Perlu dicek',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'refundable' => 'boolean',
        'price' => 'float',
    ];
}
