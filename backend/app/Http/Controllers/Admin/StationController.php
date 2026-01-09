<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StationController extends Controller
{
    public function index(): View
    {
        $stations = Station::latest()->paginate(10);

        return view('admin.stations.index', compact('stations'));
    }

    public function create(): View
    {
        return view('admin.stations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        Station::create($validated);

        return redirect()->route('admin.stations.index')
            ->with('success', 'Stazione creata con successo.');
    }

    public function show(Station $station): View
    {
        return view('admin.stations.show', compact('station'));
    }

    public function edit(Station $station): View
    {
        return view('admin.stations.edit', compact('station'));
    }

    public function update(Request $request, Station $station): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $station->update($validated);

        return redirect()->route('admin.stations.index')
            ->with('success', 'Stazione aggiornata con successo.');
    }

    public function destroy(Station $station): RedirectResponse
    {
        $station->delete();

        return redirect()->route('admin.stations.index')
            ->with('success', 'Stazione eliminata con successo.');
    }
}
