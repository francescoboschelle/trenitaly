<?php

namespace Database\Factories;

use App\Models\Train;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    protected $model = Trip::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'train_id' => Train::factory(),
            'trip_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'status' => 'scheduled',
        ];
    }
}
