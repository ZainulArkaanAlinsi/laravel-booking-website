<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $tables = 'payments';

    /** Hours a guest has to upload a transfer receipt. */
    public const PAYMENT_WINDOW_HOURS = 24;

    /** Method 1 is the front desk (cash), which has no online deadline. */
    private const FRONT_DESK_METHOD_ID = 1;

    public function scopeOverdue($query)
    {
        return $query->where('status', 'Pending')
            ->whereNull('image')
            ->where('payment_method_id', '!=', self::FRONT_DESK_METHOD_ID)
            ->where('created_at', '<', now()->subHours(self::PAYMENT_WINDOW_HOURS));
    }

    public function isOverdue(): bool
    {
        return static::overdue()->whereKey($this->getKey())->exists();
    }

    public function deadline()
    {
        return $this->created_at->copy()->addHours(self::PAYMENT_WINDOW_HOURS);
    }

    public function expire(): void
    {
        $this->close(Transaction::EXPIRED);
    }

    /** Releases the room without deleting anything. */
    public function close(string $status): void
    {
        DB::transaction(function () use ($status) {
            $this->update(['status' => $status]);
            $this->transaction()->update(['status' => $status]);
        });
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function Customer()
    {
        return $this->belongsTo(Customer::class, 'c_id');
    }
    public function Methode()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }
}
