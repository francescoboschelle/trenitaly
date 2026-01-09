<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Station;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'trip_id' => Trip::factory(),
            'departure_station_id' => Station::factory(),
            'arrival_station_id' => Station::factory(),
            'booking_code' => strtoupper(Str::random(8)),
            'passengers' => fake()->numberBetween(1, 4),
            'class' => fake()->randomElement(['first', 'second']),
            'total_price' => fake()->randomFloat(2, 20, 200),
            'status' => 'confirmed',
        ];
    }
}
