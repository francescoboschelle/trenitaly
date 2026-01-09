@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-ticket-perforated me-2"></i>{{ __('Dettagli Prenotazione') }}
            </h2>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i>Modifica
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i>Torna all'elenco
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi bi-info-circle me-2"></i>Informazioni Prenotazione
                        </span>
                        @php
                            $statusClasses = [
                                'confirmed' => 'bg-success',
                                'cancelled' => 'bg-danger',
                                'completed' => 'bg-secondary',
                            ];
                            $statusLabels = [
                                'confirmed' => 'Confermato',
                                'cancelled' => 'Cancellato',
                                'completed' => 'Completato',
                            ];
                        @endphp
                        <span class="badge {{ $statusClasses[$booking->status] ?? 'bg-secondary' }}">
                            {{ $statusLabels[$booking->status] ?? $booking->status }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Codice Prenotazione:</strong><br>
                                    <span class="fs-4 text-primary">{{ $booking->booking_code }}</span>
                                </p>
                                <p class="mb-2">
                                    <strong>Utente:</strong><br>
                                    <i class="bi bi-person me-1"></i>{{ $booking->user->name }}<br>
                                    <small class="text-muted">{{ $booking->user->email }}</small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Passeggeri:</strong><br>
                                    <i class="bi bi-people me-1"></i>{{ $booking->passengers }}
                                </p>
                                <p class="mb-2">
                                    <strong>Classe:</strong><br>
                                    <span
                                        class="badge {{ $booking->class == 'first' ? 'bg-warning text-dark' : 'bg-info' }}">
                                        {{ $booking->class == 'first' ? 'Prima Classe' : 'Seconda Classe' }}
                                    </span>
                                </p>
                                <p class="mb-2">
                                    <strong>Prezzo Totale:</strong><br>
                                    <span
                                        class="fs-4 text-success">€{{ number_format($booking->total_price, 2, ',', '.') }}</span>
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>Creato il:
                                        {{ $booking->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <small class="text-muted">
                                        <i class="bi bi-clock-history me-1"></i>Aggiornato il:
                                        {{ $booking->updated_at->format('d/m/Y H:i') }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-train-front me-2"></i>Dettagli Viaggio
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Data Viaggio:</strong><br>
                                    <i class="bi bi-calendar me-1"></i>{{ $booking->trip->trip_date->format('d/m/Y') }}
                                </p>
                                <p class="mb-2">
                                    <strong>Treno:</strong><br>
                                    <span class="badge bg-danger me-1">{{ $booking->trip->train->type }}</span>
                                    {{ $booking->trip->train->train_code }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Compagnia:</strong><br>
                                    {{ $booking->trip->train->company }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-center">
                                <div class="fs-5 fw-bold text-primary">
                                    @php
                                        $depStop = $booking->trip->stations
                                            ->where('id', $booking->departure_station_id)
                                            ->first();
                                    @endphp
                                    {{ $depStop?->pivot->departure_time ?? '-' }}
                                </div>
                                <div class="fw-bold">{{ $booking->departureStation->name }}</div>
                                <small class="text-muted">{{ $booking->departureStation->city }}</small>
                            </div>

                            <div class="flex-grow-1 px-4">
                                <div class="border-top border-2 border-primary position-relative" style="top: -8px;">
                                    <i
                                        class="bi bi-arrow-right position-absolute top-50 start-50 translate-middle bg-white px-2 text-primary"></i>
                                </div>
                            </div>

                            <div class="text-center">
                                <div class="fs-5 fw-bold text-primary">
                                    @php
                                        $arrStop = $booking->trip->stations
                                            ->where('id', $booking->arrival_station_id)
                                            ->first();
                                    @endphp
                                    {{ $arrStop?->pivot->arrival_time ?? '-' }}
                                </div>
                                <div class="fw-bold">{{ $booking->arrivalStation->name }}</div>
                                <small class="text-muted">{{ $booking->arrivalStation->city }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-gear me-2"></i>Azioni
                    </div>
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-pencil me-1"></i>Modifica Prenotazione
                        </a>
                        <a href="{{ route('admin.trips.show', $booking->trip) }}" class="btn btn-outline-primary">
                            <i class="bi bi-train-front me-1"></i>Visualizza Viaggio
                        </a>
                        <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                            onsubmit="return confirm('Sei sicuro di voler eliminare questa prenotazione?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash me-1"></i>Elimina Prenotazione
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
