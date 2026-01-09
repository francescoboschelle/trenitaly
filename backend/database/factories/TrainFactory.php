<?php

namespace Database\Factories;

use App\Models\Train;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Train>
 */
class TrainFactory extends Factory
{
    protected $model = Train::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Frecciarossa', 'Frecciargento', 'Frecciabianca', 'Intercity', 'Regionale'];
        $companies = ['Trenitalia', 'Italo'];

        return [
            'train_code' => strtoupper(fake()->unique()->bothify('??###')),
            'company' => fake()->randomElement($companies),
            'type' => fake()->randomElement($types),
            'carriages' => fake()->numberBetween(4, 12),
            'total_seats' => fake()->numberBetween(200, 600),
        ];
    }
}
