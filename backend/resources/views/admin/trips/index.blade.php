@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-calendar-check me-2"></i>{{ __('Gestione Viaggi') }}
            </h2>
            <a href="{{ route('admin.trips.create') }}" class="btn btn-trenitaly">
                <i class="bi bi-plus-lg me-1"></i>Nuovo Viaggio
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-funnel me-2"></i>Filtri
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.trips.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="status" class="form-label">Stato</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Tutti gli stati</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>
                                    Programmato</option>
                                <option value="delayed" {{ request('status') == 'delayed' ? 'selected' : '' }}>In ritardo
                                </option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                    Cancellato</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">Dal</label>
                            <input type="date" name="date_from" id="date_from" class="form-control"
                                value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">Al</label>
                            <input type="date" name="date_to" id="date_to" class="form-control"
                                value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="train_id" class="form-label">Treno</label>
                            <select name="train_id" id="train_id" class="form-select">
                                <option value="">Tutti i treni</option>
                                @foreach ($trains as $train)
                                    <option value="{{ $train->id }}"
                                        {{ request('train_id') == $train->id ? 'selected' : '' }}>
                                        {{ $train->train_code }} - {{ $train->type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="{{ route('admin.trips.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Treno</th>
                                <th>Data</th>
                                <th>Tratta</th>
                                <th>Stato</th>
                                <th>Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($trips as $trip)
                                <tr>
                                    <td><strong>#{{ $trip->id }}</strong></td>
                                    <td>
                                        <span class="badge bg-danger">{{ $trip->train->type }}</span>
                                        {{ $trip->train->train_code }}
                                    </td>
                                    <td>{{ $trip->trip_date->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($trip->stations->count() >= 2)
                                            <small>
                                                <i class="bi bi-geo-alt text-success"></i>
                                                {{ $trip->stations->first()->name }}
                                                <i class="bi bi-arrow-right mx-1"></i>
                                                <i class="bi bi-geo-alt-fill text-danger"></i>
                                                {{ $trip->stations->last()->name }}
                                            </small>
                                            <br>
                                            <small class="text-muted">{{ $trip->stations->count() }} fermate</small>
                                        @else
                                            <span class="text-muted">Nessuna fermata</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($trip->status === 'scheduled')
                                            <span class="badge bg-success">Programmato</span>
                                        @elseif ($trip->status === 'delayed')
                                            <span class="badge bg-warning text-dark">In ritardo</span>
                                        @else
                                            <span class="badge bg-danger">Cancellato</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.trips.show', $trip) }}"
                                            class="btn btn-sm btn-outline-primary" title="Visualizza">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.trips.edit', $trip) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Modifica">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Sei sicuro di voler eliminare questo viaggio?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Elimina">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Nessun viaggio trovato.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center flex-column mt-3">
                    {{ $trips->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
