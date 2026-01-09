<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Train;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainController extends Controller
{
    public function index(): View
    {
        $trains = Train::latest()->paginate(10);

        return view('admin.trains.index', compact('trains'));
    }

    public function create(): View
    {
        return view('admin.trains.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'train_code' => ['required', 'string', 'max:255', 'unique:trains'],
            'company' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'carriages' => ['required', 'integer', 'min:1'],
            'total_seats' => ['required', 'integer', 'min:1'],
        ]);

        Train::create($validated);

        return redirect()->route('admin.trains.index')
            ->with('success', 'Treno creato con successo.');
    }

    public function show(Train $train): View
    {
        $train->load('trips');

        return view('admin.trains.show', compact('train'));
    }

    public function edit(Train $train): View
    {
        return view('admin.trains.edit', compact('train'));
    }

    public function update(Request $request, Train $train): RedirectResponse
    {
        $validated = $request->validate([
            'train_code' => ['required', 'string', 'max:255', 'unique:trains,train_code,' . $train->id],
            'company' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'carriages' => ['required', 'integer', 'min:1'],
            'total_seats' => ['required', 'integer', 'min:1'],
        ]);

        $train->update($validated);

        return redirect()->route('admin.trains.index')
            ->with('success', 'Treno aggiornato con successo.');
    }

    public function destroy(Train $train): RedirectResponse
    {
        $train->delete();

        return redirect()->route('admin.trains.index')
            ->with('success', 'Treno eliminato con successo.');
    }
}
