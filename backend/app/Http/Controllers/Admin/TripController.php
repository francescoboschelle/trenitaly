<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\Train;
use App\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TripController extends Controller
{
    public function index(Request $request): View
    {
        $query = Trip::with(['train', 'stations']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('trip_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('trip_date', '<=', $request->date_to);
        }

        // Filter by train
        if ($request->filled('train_id')) {
            $query->where('train_id', $request->train_id);
        }

        $trips = $query->orderBy('trip_date', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        $trains = Train::orderBy('train_code')->get();

        return view('admin.trips.index', compact('trips', 'trains'));
    }

    public function create(Request $request): View
    {
        $trains = Train::orderBy('train_code')->get();
        $stations = Station::orderBy('name')->get();
        $stopsCount = max(2, min(20, (int) $request->get('stops', 2)));

        return view('admin.trips.create', compact('trains', 'stations', 'stopsCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Filter out empty stops
        $stops = collect($request->input('stops', []))
            ->filter(fn($stop) => !empty($stop['station_id']))
            ->values()
            ->toArray();

        $request->merge(['stops' => $stops]);

        $validated = $request->validate([
            'train_id' => ['required', 'exists:trains,id'],
            'trip_date' => ['required', 'date'],
            'status' => ['required', 'in:scheduled,delayed,cancelled'],
            'stops' => ['required', 'array', 'min:2'],
            'stops.*.station_id' => ['required', 'exists:stations,id'],
            'stops.*.arrival_time' => ['nullable', 'date_format:H:i'],
            'stops.*.departure_time' => ['nullable', 'date_format:H:i'],
            'stops.*.price_from_origin' => ['nullable', 'numeric', 'min:0'],
        ], [
            'train_id.required' => 'Seleziona un treno.',
            'train_id.exists' => 'Il treno selezionato non esiste.',
            'trip_date.required' => 'La data del viaggio è obbligatoria.',
            'trip_date.date' => 'La data del viaggio non è valida.',
            'status.required' => 'Lo stato è obbligatorio.',
            'status.in' => 'Lo stato selezionato non è valido.',
            'stops.required' => 'Aggiungi almeno due fermate.',
            'stops.min' => 'Un viaggio deve avere almeno due fermate.',
            'stops.*.station_id.required' => 'Seleziona una stazione per ogni fermata.',
            'stops.*.station_id.exists' => 'La stazione selezionata non esiste.',
            'stops.*.price_from_origin.numeric' => 'Il prezzo deve essere un numero.',
            'stops.*.price_from_origin.min' => 'Il prezzo non può essere negativo.',
        ]);

        // Create the trip
        $trip = Trip::create([
            'train_id' => $validated['train_id'],
            'trip_date' => $validated['trip_date'],
            'status' => $validated['status'],
        ]);

        // Attach stations with pivot data
        foreach ($validated['stops'] as $index => $stop) {
            $trip->stations()->attach($stop['station_id'], [
                'stop_order' => $index + 1,
                'arrival_time' => $stop['arrival_time'] ?? null,
                'departure_time' => $stop['departure_time'] ?? null,
                'price_from_origin' => $stop['price_from_origin'] ?? 0,
            ]);
        }

        return redirect()->route('admin.trips.index')
            ->with('success', 'Viaggio creato con successo.');
    }

    public function show(Trip $trip): View
    {
        $trip->load(['train', 'stations', 'bookings']);

        return view('admin.trips.show', compact('trip'));
    }

    public function edit(Request $request, Trip $trip): View
    {
        $trip->load('stations');
        $trains = Train::orderBy('train_code')->get();
        $stations = Station::orderBy('name')->get();
        
        // Use query param for stops count. Default to current stops count
        $currentStopsCount = $trip->stations->count();
        $stopsCount = max(2, min(20, (int) $request->get('stops', $currentStopsCount)));

        return view('admin.trips.edit', compact('trip', 'trains', 'stations', 'stopsCount'));
    }

    public function update(Request $request, Trip $trip): RedirectResponse
    {
        $validated = $request->validate([
            'train_id' => ['required', 'exists:trains,id'],
            'trip_date' => ['required', 'date'],
            'status' => ['required', 'in:scheduled,delayed,cancelled'],
            'stops' => ['required', 'array', 'min:2'],
            'stops.*.station_id' => ['required', 'exists:stations,id'],
            'stops.*.arrival_time' => ['nullable', 'date_format:H:i'],
            'stops.*.departure_time' => ['nullable', 'date_format:H:i'],
            'stops.*.price_from_origin' => ['required', 'numeric', 'min:0'],
        ], [
            'train_id.required' => 'Seleziona un treno.',
            'train_id.exists' => 'Il treno selezionato non esiste.',
            'trip_date.required' => 'La data del viaggio è obbligatoria.',
            'trip_date.date' => 'La data del viaggio non è valida.',
            'status.required' => 'Lo stato è obbligatorio.',
            'status.in' => 'Lo stato selezionato non è valido.',
            'stops.required' => 'Aggiungi almeno due fermate.',
            'stops.min' => 'Un viaggio deve avere almeno due fermate.',
            'stops.*.station_id.required' => 'Seleziona una stazione per ogni fermata.',
            'stops.*.station_id.exists' => 'La stazione selezionata non esiste.',
            'stops.*.price_from_origin.required' => 'Il prezzo è obbligatorio per ogni fermata.',
            'stops.*.price_from_origin.numeric' => 'Il prezzo deve essere un numero.',
            'stops.*.price_from_origin.min' => 'Il prezzo non può essere negativo.',
        ]);

        $trip->update([
            'train_id' => $validated['train_id'],
            'trip_date' => $validated['trip_date'],
            'status' => $validated['status'],
        ]);

        // Sync stations
        $trip->stations()->detach();

        foreach ($validated['stops'] as $index => $stop) {
            $trip->stations()->attach($stop['station_id'], [
                'stop_order' => $index + 1,
                'arrival_time' => $stop['arrival_time'] ?? null,
                'departure_time' => $stop['departure_time'] ?? null,
                'price_from_origin' => $stop['price_from_origin'],
            ]);
        }

        return redirect()->route('admin.trips.index')
            ->with('success', 'Viaggio aggiornato con successo.');
    }

    public function destroy(Trip $trip): RedirectResponse
    {
        // Check if trip has bookings
        if ($trip->bookings()->exists()) {
            return redirect()->route('admin.trips.index')
                ->with('error', 'Impossibile eliminare il viaggio: esistono prenotazioni associate.');
        }

        $trip->delete();

        return redirect()->route('admin.trips.index')
            ->with('success', 'Viaggio eliminato con successo.');
    }
}
