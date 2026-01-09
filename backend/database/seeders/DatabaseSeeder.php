<?php

namespace Database\Seeders;

use App\Models\Station;
use App\Models\Train;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // USERS

        // Test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Additional users
        User::factory(10)->create();

        // TRAINS

        $trains = Train::factory(30)->create();

        // STATIONS

        $stationsData = [
            ['name' => 'Roma Termini', 'city' => 'Roma', 'region' => 'Lazio'],
            ['name' => 'Milano Centrale', 'city' => 'Milano', 'region' => 'Lombardia'],
            ['name' => 'Napoli Centrale', 'city' => 'Napoli', 'region' => 'Campania'],
            ['name' => 'Firenze Santa Maria Novella', 'city' => 'Firenze', 'region' => 'Toscana'],
            ['name' => 'Bologna Centrale', 'city' => 'Bologna', 'region' => 'Emilia-Romagna'],
            ['name' => 'Venezia Santa Lucia', 'city' => 'Venezia', 'region' => 'Veneto'],
            ['name' => 'Torino Porta Nuova', 'city' => 'Torino', 'region' => 'Piemonte'],
            ['name' => 'Genova Piazza Principe', 'city' => 'Genova', 'region' => 'Liguria'],
            ['name' => 'Palermo Centrale', 'city' => 'Palermo', 'region' => 'Sicilia'],
            ['name' => 'Bari Centrale', 'city' => 'Bari', 'region' => 'Puglia'],
            ['name' => 'Verona Porta Nuova', 'city' => 'Verona', 'region' => 'Veneto'],
            ['name' => 'Padova', 'city' => 'Padova', 'region' => 'Veneto'],
        ];

        $stations = collect();
        foreach ($stationsData as $data) {
            $stations->push(Station::create($data));
        }

        // ROUTES

        // Route templates
        $routeTemplates = [
            // Milano - Roma (via Bologna, Firenze)
            [
                'cities' => ['Milano', 'Bologna', 'Firenze', 'Roma'],
                'prices' => [0, 35, 55, 85],
                'durations' => [0, 60, 95, 170],
            ],
            // Roma - Napoli (direct)
            [
                'cities' => ['Roma', 'Napoli'],
                'prices' => [0, 45],
                'durations' => [0, 70],
            ],
            // Torino - Venezia (via Milano, Verona, Padova)
            [
                'cities' => ['Torino', 'Milano', 'Verona', 'Padova', 'Venezia'],
                'prices' => [0, 25, 50, 60, 75],
                'durations' => [0, 50, 120, 150, 180],
            ],
            // Milano - Venezia (via Verona, Padova)
            [
                'cities' => ['Milano', 'Verona', 'Padova', 'Venezia'],
                'prices' => [0, 30, 45, 55],
                'durations' => [0, 70, 100, 130],
            ],
            // Firenze - Bologna (direct)
            [
                'cities' => ['Firenze', 'Bologna'],
                'prices' => [0, 25],
                'durations' => [0, 35],
            ],
            // Roma - Firenze (direct)
            [
                'cities' => ['Roma', 'Firenze'],
                'prices' => [0, 40],
                'durations' => [0, 85],
            ],
            // Napoli - Roma - Firenze - Bologna - Milano
            [
                'cities' => ['Napoli', 'Roma', 'Firenze', 'Bologna', 'Milano'],
                'prices' => [0, 45, 80, 100, 130],
                'durations' => [0, 70, 155, 190, 250],
            ],
            // Genova - Milano - Bologna
            [
                'cities' => ['Genova', 'Milano', 'Bologna'],
                'prices' => [0, 30, 65],
                'durations' => [0, 90, 150],
            ],
            // Bari - Napoli - Roma
            [
                'cities' => ['Bari', 'Napoli', 'Roma'],
                'prices' => [0, 55, 95],
                'durations' => [0, 180, 250],
            ],
            // Bologna - Venezia (via Padova)
            [
                'cities' => ['Bologna', 'Padova', 'Venezia'],
                'prices' => [0, 25, 35],
                'durations' => [0, 60, 90],
            ],
        ];

        // Starting times
        $departureTimes = ['06:00', '07:30', '08:45', '10:00', '11:30', '13:00', '14:30', '16:00', '17:30', '19:00', '20:30'];

        // TRIPS

        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        
        $totalTrips = 0;
        $delayedCount = 0;
        $cancelledCount = 0;

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // Generate 8-15 trips per day
            $tripsPerDay = rand(8, 15);
            
            for ($i = 0; $i < $tripsPerDay; $i++) {
                $route = $routeTemplates[array_rand($routeTemplates)];
                $departureTime = $departureTimes[array_rand($departureTimes)];
                
                // Determine status
                $statusRand = rand(1, 100);
                if ($statusRand <= 3) {
                    $status = 'cancelled';
                    $cancelledCount++;
                } elseif ($statusRand <= 10) {
                    $status = 'delayed';
                    $delayedCount++;
                } else {
                    $status = 'scheduled';
                }

                // Create the trip
                $trip = Trip::create([
                    'train_id' => $trains->random()->id,
                    'trip_date' => $date->toDateString(),
                    'status' => $status,
                ]);

                // Attach stations with times and prices
                $baseTime = Carbon::createFromFormat('H:i', $departureTime);
                
                foreach ($route['cities'] as $index => $city) {
                    $station = $stations->where('city', $city)->first();
                    if (!$station) continue;

                    $arrivalTime = null;
                    $departureTimeStop = null;

                    if ($index === 0) {
                        // First stop: only departure
                        $departureTimeStop = $baseTime->format('H:i');
                    } elseif ($index === count($route['cities']) - 1) {
                        // Last stop: only arrival
                        $arrivalTime = $baseTime->copy()->addMinutes($route['durations'][$index])->format('H:i');
                    } else {
                        // Middle stops: both arrival and departure
                        $arrivalTime = $baseTime->copy()->addMinutes($route['durations'][$index])->format('H:i');
                        $departureTimeStop = $baseTime->copy()->addMinutes($route['durations'][$index] + 5)->format('H:i');
                    }

                    // Add price variation
                    $priceVariation = $route['prices'][$index] * (rand(85, 115) / 100);
                    
                    $trip->stations()->attach($station->id, [
                        'stop_order' => $index + 1,
                        'arrival_time' => $arrivalTime,
                        'departure_time' => $departureTimeStop,
                        'price_from_origin' => round($priceVariation, 2),
                    ]);
                }

                $totalTrips++;
            }
        }
    }
}
