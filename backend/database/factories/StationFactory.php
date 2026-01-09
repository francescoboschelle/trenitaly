<?php

namespace Database\Factories;

use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Station>
 */
class StationFactory extends Factory
{
    protected $model = Station::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $italianCities = [
            ['city' => 'Roma', 'region' => 'Lazio', 'station' => 'Roma Termini'],
            ['city' => 'Milano', 'region' => 'Lombardia', 'station' => 'Milano Centrale'],
            ['city' => 'Napoli', 'region' => 'Campania', 'station' => 'Napoli Centrale'],
            ['city' => 'Firenze', 'region' => 'Toscana', 'station' => 'Firenze Santa Maria Novella'],
            ['city' => 'Bologna', 'region' => 'Emilia-Romagna', 'station' => 'Bologna Centrale'],
            ['city' => 'Venezia', 'region' => 'Veneto', 'station' => 'Venezia Santa Lucia'],
            ['city' => 'Torino', 'region' => 'Piemonte', 'station' => 'Torino Porta Nuova'],
            ['city' => 'Genova', 'region' => 'Liguria', 'station' => 'Genova Piazza Principe'],
            ['city' => 'Palermo', 'region' => 'Sicilia', 'station' => 'Palermo Centrale'],
            ['city' => 'Bari', 'region' => 'Puglia', 'station' => 'Bari Centrale'],
        ];

        $selected = fake()->randomElement($italianCities);

        return [
            'name' => $selected['station'],
            'city' => $selected['city'],
            'region' => $selected['region'],
            'address' => fake()->streetAddress(),
        ];
    }
}
