<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'train_id',
        'trip_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'trip_date' => 'date',
        ];
    }

    public function train(): BelongsTo
    {
        return $this->belongsTo(Train::class);
    }

    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class)
            ->withPivot(['stop_order', 'arrival_time', 'departure_time', 'price_from_origin'])
            ->withTimestamps()
            ->orderByPivot('stop_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get available seats for this trip
     */
    public function getAvailableSeatsAttribute(): int
    {
        $totalSeats = $this->train?->total_seats ?? 0;
        $bookedSeats = $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->sum('passengers');

        return $totalSeats - $bookedSeats;
    }
}
