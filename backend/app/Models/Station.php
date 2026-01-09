<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'region',
        'address',
    ];

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class)
            ->withPivot(['stop_order', 'arrival_time', 'departure_time', 'price_from_origin'])
            ->withTimestamps();
    }
}
