@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-calendar-check me-2"></i>Viaggio #{{ $trip->id }}
            </h2>
            <a href="{{ route('admin.trips.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Torna alla lista
            </a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-info-circle me-2"></i>Informazioni Viaggio
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">Treno:</dt>
                            <dd class="col-7">
                                <span class="badge bg-danger">{{ $trip->train->type }}</span>
                                <strong>{{ $trip->train->train_code }}</strong>
                            </dd>

                            <dt class="col-5 text-muted">Compagnia:</dt>
                            <dd class="col-7">{{ $trip->train->company }}</dd>

                            <dt class="col-5 text-muted">Data:</dt>
                            <dd class="col-7">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $trip->trip_date->format('d/m/Y') }}
                                @if ($trip->trip_date->isToday())
                                    <span class="badge bg-primary">Oggi</span>
                                @elseif ($trip->trip_date->isFuture())
                                    <span class="badge bg-info">Futuro</span>
                                @else
                                    <span class="badge bg-secondary">Passato</span>
                                @endif
                            </dd>

                            <dt class="col-5 text-muted">Stato:</dt>
                            <dd class="col-7">
                                @if ($trip->status === 'scheduled')
                                    <span class="badge bg-success">Programmato</span>
                                @elseif ($trip->status === 'delayed')
                                    <span class="badge bg-warning text-dark">In ritardo</span>
                                @else
                                    <span class="badge bg-danger">Cancellato</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-graph-up me-2"></i>Statistiche
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 border-end">
                                <h3 class="text-trenitaly mb-0">{{ $trip->bookings->count() }}</h3>
                                <small class="text-muted">Prenotazioni</small>
                            </div>
                            <div class="col-6">
                                <h3 class="text-trenitaly mb-0">{{ $trip->available_seats }}</h3>
                                <small class="text-muted">Posti disponibili</small>
                            </div>
                        </div>

                        <hr>

                        <div class="progress" style="height: 25px;">
                            @php
                                $occupancyRate =
                                    $trip->train->total_seats > 0
                                        ? (($trip->train->total_seats - $trip->available_seats) /
                                                $trip->train->total_seats) *
                                            100
                                        : 0;
                            @endphp
                            <div class="progress-bar bg-trenitaly" role="progressbar" style="width: {{ $occupancyRate }}%"
                                aria-valuenow="{{ $occupancyRate }}" aria-valuemin="0" aria-valuemax="100">
                                {{ number_format($occupancyRate, 0) }}% occupato
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ $trip->train->total_seats - $trip->available_seats }} / {{ $trip->train->total_seats }}
                            posti occupati
                        </small>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-gear me-2"></i>Azioni
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.trips.edit', $trip) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil me-2"></i>Modifica Viaggio
                            </a>
                            <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST"
                                onsubmit="return confirm('Sei sicuro di voler eliminare questo viaggio?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-trash me-2"></i>Elimina Viaggio
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-geo-alt me-2"></i>Percorso ({{ $trip->stations->count() }} fermate)
                    </div>
                    <div class="card-body">
                        @if ($trip->stations->count() > 0)
                            <div class="timeline">
                                @foreach ($trip->stations as $index => $station)
                                    <div class="timeline-item mb-4">
                                        <div class="d-flex">
                                            <div class="timeline-marker me-3">
                                                @if ($index === 0)
                                                    <span class="badge rounded-pill bg-success p-2">
                                                        <i class="bi bi-geo-alt"></i>
                                                    </span>
                                                @elseif ($index === $trip->stations->count() - 1)
                                                    <span class="badge rounded-pill bg-danger p-2">
                                                        <i class="bi bi-geo-alt-fill"></i>
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-secondary p-2">
                                                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="timeline-content flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1">
                                                            <strong>{{ $station->name }}</strong>
                                                            <small class="text-muted">({{ $station->city }})</small>
                                                        </h6>
                                                        <small class="text-muted">
                                                            @if ($station->pivot->arrival_time)
                                                                <i class="bi bi-box-arrow-in-down me-1"></i>
                                                                Arr:
                                                                {{ \Carbon\Carbon::parse($station->pivot->arrival_time)->format('H:i') }}
                                                            @endif
                                                            @if ($station->pivot->departure_time)
                                                                <i class="bi bi-box-arrow-up ms-2 me-1"></i>
                                                                Part:
                                                                {{ \Carbon\Carbon::parse($station->pivot->departure_time)->format('H:i') }}
                                                            @endif
                                                        </small>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="badge bg-light text-dark">
                                                            €{{ number_format($station->pivot->price_from_origin, 2) }}
                                                        </span>
                                                        <br>
                                                        <small class="text-muted">dalla partenza</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($index < $trip->stations->count() - 1)
                                            <div class="timeline-line ms-3 ps-2 border-start border-2"
                                                style="height: 20px;"></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if ($trip->stations->count() >= 2)
                                <hr>
                                <h6><i class="bi bi-currency-euro me-2"></i>Prezzo tratta completa</h6>
                                <p class="mb-0">
                                    <strong>{{ $trip->stations->first()->name }}</strong>
                                    <i class="bi bi-arrow-right mx-2"></i>
                                    <strong>{{ $trip->stations->last()->name }}</strong>:
                                    <span class="badge bg-trenitaly fs-6">
                                        €{{ number_format($trip->stations->last()->pivot->price_from_origin - $trip->stations->first()->pivot->price_from_origin, 2) }}
                                    </span>
                                </p>
                            @endif
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>
                                Nessuna fermata configurata per questo viaggio.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-ticket-perforated me-2"></i>Prenotazioni Recenti
                    </div>
                    <div class="card-body">
                        @if ($trip->bookings->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Passeggero</th>
                                            <th>Tratta</th>
                                            <th>Passeggeri</th>
                                            <th>Stato</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($trip->bookings->take(10) as $booking)
                                            <tr>
                                                <td>#{{ $booking->id }}</td>
                                                <td>{{ $booking->passenger_name ?? 'N/D' }}</td>
                                                <td>
                                                    @if ($booking->departureStation && $booking->arrivalStation)
                                                        {{ $booking->departureStation->name }} →
                                                        {{ $booking->arrivalStation->name }}
                                                    @else
                                                        N/D
                                                    @endif
                                                </td>
                                                <td>{{ $booking->passengers }}</td>
                                                <td>
                                                    @if ($booking->status === 'confirmed')
                                                        <span class="badge bg-success">Confermata</span>
                                                    @elseif ($booking->status === 'pending')
                                                        <span class="badge bg-warning text-dark">In attesa</span>
                                                    @else
                                                        <span class="badge bg-danger">Cancellata</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if ($trip->bookings->count() > 10)
                                <div class="text-muted small">
                                    Mostrate 10 di {{ $trip->bookings->count() }} prenotazioni.
                                </div>
                            @endif
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-ticket-perforated fs-1 d-block mb-2"></i>
                                Nessuna prenotazione per questo viaggio.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-trenitaly {
            background-color: #c62828 !important;
        }
    </style>
@endsection
