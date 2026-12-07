<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    /** Share of the whole stay paid up front, online and at the front desk. */
    public const DOWN_PAYMENT_RATE = 0.5;

    /** Status of a booking whose payment window passed. */
    public const EXPIRED = 'Expired';

    public function scopeActive($query)
    {
        return $query->where('status', '!=', self::EXPIRED);
    }

    /**
     * Stays that share at least one night with the given range.
     * Check-out and check-in on the same day do not overlap.
     */
    public function scopeOverlapping($query, $from, $to)
    {
        return $query->active()
            ->whereDate('check_in', '<', Carbon::parse($to)->toDateString())
            ->whereDate('check_out', '>', Carbon::parse($from)->toDateString());
    }

    public function Customer()
    {
        return $this->belongsTo(Customer::class, 'c_id');
    }
    public function Room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
    public function Payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getTotalPrice()
    {
        $day = $this->check_in->diffindays($this->check_out);
        $room_price = $this->room->price;
        $total_price = $room_price * $day;
        return $total_price;
    }

    public function getDateDifferenceWithPlural()
    {
        $day = $this->check_in->diffindays($this->check_out);
        $plural = Str::plural('Day', $day);
        return $day . ' ' . $plural;
    }

    public function getTotalPayment()
    {
        $totalPayment = 0;
        foreach ($this->Payments as $payment) {
            if ($payment->status == self::EXPIRED) {
                continue;
            }
            if ($payment->status == 'Pending') {
                $totalPayment = 0;
            } else {
                $totalPayment += $payment->price;
            }
        }
        return $totalPayment;
    }

    public function getMinimumDownPayment()
    {
        $dayDifference =  $this->check_in->diffindays($this->check_out);
        $minimumDownPayment = ($this->room->price * $dayDifference) * 0.15;
        return $minimumDownPayment;
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'c_id');
    }
}
