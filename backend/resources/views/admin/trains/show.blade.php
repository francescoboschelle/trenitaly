@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-train-front me-2"></i>{{ __('Dettaglio Treno') }}: {{ $train->train_code }}
            </h2>
            <a href="{{ route('admin.trains.edit', $train) }}" class="btn btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i>Modifica
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Codice Treno</small>
                        <p class="h5 mb-0">{{ $train->train_code }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Compagnia</small>
                        <p class="h5 mb-0">{{ $train->company }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Tipo</small>
                        <p class="mb-0"><span class="badge bg-danger">{{ $train->type }}</span></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Carrozze</small>
                        <p class="h5 mb-0">{{ $train->carriages }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Posti Totali</small>
                        <p class="h5 mb-0">{{ $train->total_seats }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Creato il</small>
                        <p class="h5 mb-0">{{ $train->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($train->trips->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Viaggi associati ({{ $train->trips->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Data</th>
                                    <th>Stato</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($train->trips->take(10) as $trip)
                                    <tr>
                                        <td>{{ $trip->trip_date->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($trip->status === 'scheduled')
                                                <span class="badge bg-success">{{ ucfirst($trip->status) }}</span>
                                            @elseif($trip->status === 'delayed')
                                                <span
                                                    class="badge bg-warning text-dark">{{ ucfirst($trip->status) }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($trip->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if ($train->trips->count() > 10)
                            <p class="text-muted small">...e altri {{ $train->trips->count() - 10 }} viaggi</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <a href="{{ route('admin.trains.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Torna alla lista
        </a>
    </div>
@endsection
