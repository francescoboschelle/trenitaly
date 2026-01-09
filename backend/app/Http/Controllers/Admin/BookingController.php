<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Station;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['user', 'trip.train', 'departureStation', 'arrivalStation']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by booking code
        if ($request->filled('booking_code')) {
            $query->where('booking_code', 'like', '%' . $request->booking_code . '%');
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereHas('trip', fn($q) => $q->whereDate('trip_date', '>=', $request->from_date));
        }
        if ($request->filled('to_date')) {
            $query->whereHas('trip', fn($q) => $q->whereDate('trip_date', '<=', $request->to_date));
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $trips = Trip::with(['train', 'stations'])
            ->where('status', 'scheduled')
            ->whereDate('trip_date', '>=', now())
            ->orderBy('trip_date')
            ->get();
        $stations = Station::orderBy('name')->get();

        return view('admin.bookings.create', compact('users', 'trips', 'stations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'trip_id' => ['required', 'exists:trips,id'],
            'departure_station_id' => ['required', 'exists:stations,id'],
            'arrival_station_id' => ['required', 'exists:stations,id', 'different:departure_station_id'],
            'passengers' => ['required', 'integer', 'min:1', 'max:9'],
            'class' => ['required', 'in:first,second'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:confirmed,cancelled,completed'],
        ]);

        Booking::create($validated);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Prenotazione creata con successo.');
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'trip.train', 'trip.stations', 'departureStation', 'arrivalStation']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking): View
    {
        $booking->load(['user', 'trip', 'departureStation', 'arrivalStation']);
        
        $users = User::orderBy('name')->get();
        $trips = Trip::with(['train', 'stations'])
            ->where('status', 'scheduled')
            ->orderBy('trip_date')
            ->get();
        $stations = Station::orderBy('name')->get();

        return view('admin.bookings.edit', compact('booking', 'users', 'trips', 'stations'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'trip_id' => ['required', 'exists:trips,id'],
            'departure_station_id' => ['required', 'exists:stations,id'],
            'arrival_station_id' => ['required', 'exists:stations,id', 'different:departure_station_id'],
            'passengers' => ['required', 'integer', 'min:1', 'max:9'],
            'class' => ['required', 'in:first,second'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:confirmed,cancelled,completed'],
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Prenotazione aggiornata con successo.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Prenotazione eliminata con successo.');
    }
}
