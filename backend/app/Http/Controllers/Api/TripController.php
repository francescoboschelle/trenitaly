<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\Trip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TripController extends Controller
{
    private const POPULAR_ROUTES = [
        ['from' => 'Milano', 'to' => 'Roma'],
        ['from' => 'Roma', 'to' => 'Napoli'],
        ['from' => 'Torino', 'to' => 'Venezia'],
        ['from' => 'Firenze', 'to' => 'Bologna'],
        ['from' => 'Roma', 'to' => 'Firenze'],
        ['from' => 'Milano', 'to' => 'Venezia'],
    ];

    public function popularRoutes(): JsonResponse
    {
        $popularRoutes = self::POPULAR_ROUTES;
        $tomorrow = now()->addDay()->toDateString();
        
        $routes = collect($popularRoutes)->map(function ($route) use ($tomorrow) {
            $fromStation = Station::where('city', $route['from'])->first();
            $toStation = Station::where('city', $route['to'])->first();
            
            if (!$fromStation || !$toStation) {
                return null;
            }

            // Check if there's at least one available trip tomorrow
            $availableTrip = Trip::with(['train', 'stations'])
                ->whereDate('trip_date', $tomorrow)
                ->where('status', 'scheduled')
                ->whereHas('stations', fn($q) => $q->where('station_id', $fromStation->id))
                ->whereHas('stations', fn($q) => $q->where('station_id', $toStation->id))
                ->get()
                ->first(function ($trip) use ($fromStation, $toStation) {
                    $depStop = $trip->stations->where('id', $fromStation->id)->first();
                    $arrStop = $trip->stations->where('id', $toStation->id)->first();
                    
                    return $depStop && $arrStop && 
                           $depStop->pivot->stop_order < $arrStop->pivot->stop_order &&
                           $trip->available_seats > 0;
                });

            if (!$availableTrip) {
                return null;
            }

            $depStop = $availableTrip->stations->where('id', $fromStation->id)->first();
            $arrStop = $availableTrip->stations->where('id', $toStation->id)->first();
            $price = $arrStop->pivot->price_from_origin - $depStop->pivot->price_from_origin;

            return [
                'from_station' => $fromStation,
                'to_station' => $toStation,
                'price_from' => round($price, 2),
                'trips_count' => Trip::whereDate('trip_date', $tomorrow)
                    ->where('status', 'scheduled')
                    ->whereHas('stations', fn($q) => $q->where('station_id', $fromStation->id))
                    ->whereHas('stations', fn($q) => $q->where('station_id', $toStation->id))
                    ->count(),
            ];
        })->filter()->values();

        return response()->json(['routes' => $routes]);
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'departure_station_id' => ['required', 'exists:stations,id'],
            'arrival_station_id' => ['required', 'exists:stations,id'],
            'date' => ['required', 'date'],
            'passengers' => ['nullable', 'integer', 'min:1'],
        ]);

        $departureStationId = $validated['departure_station_id'];
        $arrivalStationId = $validated['arrival_station_id'];
        $date = $validated['date'];
        $passengers = $validated['passengers'] ?? 1;

        // Find trips that have both stations with departure before arrival
        $trips = Trip::with(['train', 'stations'])
            ->whereDate('trip_date', $date)
            ->where('status', 'scheduled')
            ->whereHas('stations', function ($q) use ($departureStationId) {
                $q->where('station_id', $departureStationId);
            })
            ->whereHas('stations', function ($q) use ($arrivalStationId) {
                $q->where('station_id', $arrivalStationId);
            })
            ->get()
            ->filter(function ($trip) use ($departureStationId, $arrivalStationId, $passengers) {
                $departureStop = $trip->stations->where('id', $departureStationId)->first();
                $arrivalStop = $trip->stations->where('id', $arrivalStationId)->first();

                // Ensure departure comes before arrival
                if (!$departureStop || !$arrivalStop) {
                    return false;
                }

                $departureOrder = $departureStop->pivot->stop_order;
                $arrivalOrder = $arrivalStop->pivot->stop_order;

                if ($departureOrder >= $arrivalOrder) {
                    return false;
                }

                // Check available seats
                return $trip->available_seats >= $passengers;
            })
            ->map(function ($trip) use ($departureStationId, $arrivalStationId) {
                $departureStop = $trip->stations->where('id', $departureStationId)->first();
                $arrivalStop = $trip->stations->where('id', $arrivalStationId)->first();

                // Calculate price
                $price = $arrivalStop->pivot->price_from_origin - $departureStop->pivot->price_from_origin;

                return [
                    'trip' => $trip,
                    'departure_station' => $departureStop,
                    'arrival_station' => $arrivalStop,
                    'departure_time' => $departureStop->pivot->departure_time,
                    'arrival_time' => $arrivalStop->pivot->arrival_time,
                    'price' => $price,
                    'available_seats' => $trip->available_seats,
                ];
            })
            ->values();

        return response()->json([
            'results' => $trips,
        ]);
    }

    public function show(Trip $trip): JsonResponse
    {
        return response()->json([
            'trip' => $trip->load(['train', 'stations']),
            'available_seats' => $trip->available_seats,
        ]);
    }
}
