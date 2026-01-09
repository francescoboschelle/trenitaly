@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="fs-4 text-secondary my-4">
            <i class="bi bi-speedometer2 me-2"></i>{{ __('Dashboard Admin') }}
        </h2>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Benvenuto, {{ Auth::user()->name }}!</h5>
                <p class="card-text text-muted">Gestisci i treni e le stazioni del sistema Trenitaly.</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted small">Treni</h6>
                        <h2 class="text-trenitaly mb-0">{{ \App\Models\Train::count() }}</h2>
                        <a href="{{ route('admin.trains.index') }}" class="text-decoration-none small">
                            Gestisci <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted small">Stazioni</h6>
                        <h2 class="text-trenitaly mb-0">{{ \App\Models\Station::count() }}</h2>
                        <a href="{{ route('admin.stations.index') }}" class="text-decoration-none small">
                            Gestisci <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted small">Viaggi Totali</h6>
                        <h2 class="text-trenitaly mb-0">{{ \App\Models\Trip::count() }}</h2>
                        <a href="{{ route('admin.trips.index') }}" class="text-decoration-none small">
                            Gestisci <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted small">Viaggi Futuri</h6>
                        <h2 class="text-trenitaly mb-0">{{ \App\Models\Trip::where('trip_date', '>=', now())->count() }}
                        </h2>
                        <a href="{{ route('admin.trips.index', ['date_from' => now()->format('Y-m-d')]) }}"
                            class="text-decoration-none small">
                            Visualizza <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Azioni Rapide</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.trains.create') }}" class="btn btn-trenitaly me-2">
                    <i class="bi bi-plus-lg me-1"></i>Nuovo Treno
                </a>
                <a href="{{ route('admin.stations.create') }}" class="btn btn-trenitaly me-2">
                    <i class="bi bi-plus-lg me-1"></i>Nuova Stazione
                </a>
                <a href="{{ route('admin.trips.create') }}" class="btn btn-trenitaly me-2">
                    <i class="bi bi-plus-lg me-1"></i>Nuovo Viaggio
                </a>
                <a href="{{ route('admin.bookings.create') }}" class="btn btn-trenitaly">
                    <i class="bi bi-plus-lg me-1"></i>Nuova Prenotazione
                </a>
            </div>
        </div>
    </div>
@endsection
