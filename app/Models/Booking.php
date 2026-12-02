<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const RATE_PER_HOUR = 50000;

    public const LEGACY_DEFAULT_AMOUNT = 50000;

    protected $fillable = [
        'user_id',
        'room_id',
        'booking_date',
        'start_time',
        'end_time',
        'amount',
        'status',
    ];

    public function durationInHours(): int
    {
        return (int) (Carbon::parse($this->start_time)
            ->diffInMinutes(Carbon::parse($this->end_time)) / 60);
    }

    public function amountForDisplay(): string
    {
        return (string) ($this->payment?->amount ?? $this->amount ?? self::LEGACY_DEFAULT_AMOUNT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
