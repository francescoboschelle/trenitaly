@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-geo-alt me-2"></i>{{ $station->name }}
            </h2>
            <a href="{{ route('admin.stations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Torna alla lista
            </a>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Informazioni Stazione</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Nome:</dt>
                            <dd class="col-sm-8">{{ $station->name }}</dd>

                            <dt class="col-sm-4 text-muted">Città:</dt>
                            <dd class="col-sm-8">{{ $station->city }}</dd>

                            <dt class="col-sm-4 text-muted">Regione:</dt>
                            <dd class="col-sm-8">
                                @if ($station->region)
                                    <span class="badge bg-primary">{{ $station->region }}</span>
                                @else
                                    <span class="text-muted">Non specificata</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4 text-muted">Indirizzo:</dt>
                            <dd class="col-sm-8">{{ $station->address ?? 'Non specificato' }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-graph-up me-2"></i>Statistiche</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <span class="display-4 text-trenitaly fw-bold">{{ $station->trips()->count() }}</span>
                            <p class="text-muted mb-0">Viaggi che transitano</p>
                        </div>

                        <dl class="row mb-0">
                            <dt class="col-sm-5 text-muted">Creata il:</dt>
                            <dd class="col-sm-7">{{ $station->created_at->format('d/m/Y H:i') }}</dd>

                            <dt class="col-sm-5 text-muted">Ultima modifica:</dt>
                            <dd class="col-sm-7">{{ $station->updated_at->format('d/m/Y H:i') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Ultimi Viaggi da/per questa Stazione
                </h5>
            </div>
            <div class="card-body">
                @php
                    $recentTrips = $station->trips()->with('train')->orderBy('trip_date', 'desc')->take(5)->get();
                @endphp

                @if ($recentTrips->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Treno</th>
                                    <th>Data</th>
                                    <th>Orario</th>
                                    <th>Stato</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentTrips as $trip)
                                    <tr>
                                        <td>
                                            <strong>{{ $trip->train->train_code }}</strong>
                                            <small class="text-muted d-block">{{ $trip->train->type }}</small>
                                        </td>
                                        <td>{{ $trip->trip_date->format('d/m/Y') }}</td>
                                        <td>
                                            @php $pivot = $trip->pivot; @endphp
                                            @if ($pivot->arrival_time)
                                                <small class="text-muted">Arr:</small>
                                                {{ \Carbon\Carbon::parse($pivot->arrival_time)->format('H:i') }}
                                            @endif
                                            @if ($pivot->departure_time)
                                                <small class="text-muted">Dep:</small>
                                                {{ \Carbon\Carbon::parse($pivot->departure_time)->format('H:i') }}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($trip->status === 'scheduled')
                                                <span class="badge bg-success">Scheduled</span>
                                            @elseif ($trip->status === 'delayed')
                                                <span class="badge bg-warning text-dark">Delayed</span>
                                            @else
                                                <span class="badge bg-danger">Cancelled</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Nessun viaggio trovato per questa stazione.
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.stations.edit', $station) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>Modifica
            </a>
            <form action="{{ route('admin.stations.destroy', $station) }}" method="POST"
                onsubmit="return confirm('Sei sicuro di voler eliminare questa stazione?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i>Elimina
                </button>
            </form>
        </div>
    </div>
@endsection
