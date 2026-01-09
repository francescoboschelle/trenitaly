@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="fs-4 text-secondary my-4">
            <i class="bi bi-pencil me-2"></i>{{ __('Modifica Viaggio') }} #{{ $trip->id }}
        </h2>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-info-circle me-2"></i>Informazioni Viaggio
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="train_id" class="form-label">Treno <span class="text-danger">*</span></label>
                            <select name="train_id" id="train_id" form="tripForm"
                                class="form-select @error('train_id') is-invalid @enderror" required>
                                <option value="">Seleziona un treno</option>
                                @foreach ($trains as $train)
                                    <option value="{{ $train->id }}"
                                        {{ old('train_id', $trip->train_id) == $train->id ? 'selected' : '' }}>
                                        {{ $train->train_code }} - {{ $train->type }} ({{ $train->total_seats }} posti)
                                    </option>
                                @endforeach
                            </select>
                            @error('train_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="trip_date" class="form-label">Data Viaggio <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="trip_date" id="trip_date" form="tripForm"
                                value="{{ old('trip_date', $trip->trip_date->format('Y-m-d')) }}"
                                class="form-control @error('trip_date') is-invalid @enderror" required>
                            @error('trip_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Stato <span class="text-danger">*</span></label>
                            <select name="status" id="status" form="tripForm"
                                class="form-select @error('status') is-invalid @enderror" required>
                                <option value="scheduled"
                                    {{ old('status', $trip->status) == 'scheduled' ? 'selected' : '' }}>Programmato
                                </option>
                                <option value="delayed" {{ old('status', $trip->status) == 'delayed' ? 'selected' : '' }}>
                                    In ritardo
                                </option>
                                <option value="cancelled"
                                    {{ old('status', $trip->status) == 'cancelled' ? 'selected' : '' }}>Cancellato
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.trips.edit', $trip) }}">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-hash me-2"></i>Numero Fermate
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-2">
                                <input type="number" name="stops" class="form-control" min="2" max="20"
                                    value="{{ $stopsCount }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                            <p class="text-muted small mt-2 mb-0">Numero totale di fermate (incluse partenza e arrivo)</p>
                        </div>
                    </div>
                </form>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-graph-up me-2"></i>Statistiche
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-6 text-muted">Prenotazioni:</dt>
                            <dd class="col-6">{{ $trip->bookings->count() }}</dd>

                            <dt class="col-6 text-muted">Posti disponibili:</dt>
                            <dd class="col-6">{{ $trip->available_seats }} / {{ $trip->train->total_seats }}</dd>

                            <dt class="col-6 text-muted">Creato il:</dt>
                            <dd class="col-6">{{ $trip->created_at->format('d/m/Y') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-geo-alt me-2"></i>Fermate del Viaggio ({{ $stopsCount }})
                    </div>
                    <div class="card-body">
                        @error('stops')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        @for ($i = 0; $i < $stopsCount; $i++)
                            @php
                                $isFirst = $i === 0;
                                $isLast = $i === $stopsCount - 1;
                                $stopLabel = $isFirst ? 'Partenza' : ($isLast ? 'Arrivo' : 'Fermata intermedia');

                                // Get existing stop data
                                $existingStop = $trip->stations->get($i);
                                $stationId = old("stops.{$i}.station_id", $existingStop?->id);
                                $arrivalTime = old(
                                    "stops.{$i}.arrival_time",
                                    $existingStop?->pivot->arrival_time
                                        ? \Carbon\Carbon::parse($existingStop->pivot->arrival_time)->format('H:i')
                                        : '',
                                );
                                $departureTime = old(
                                    "stops.{$i}.departure_time",
                                    $existingStop?->pivot->departure_time
                                        ? \Carbon\Carbon::parse($existingStop->pivot->departure_time)->format('H:i')
                                        : '',
                                );
                                $priceFromOrigin = old(
                                    "stops.{$i}.price_from_origin",
                                    $existingStop?->pivot->price_from_origin ?? ($isFirst ? '0' : ''),
                                );
                            @endphp

                            <div class="stop-row card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0">
                                            <span class="badge bg-trenitaly me-2">{{ $i + 1 }}</span>
                                            <span class="stop-label">{{ $stopLabel }}</span>
                                            <span class="text-danger">*</span>
                                        </h6>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Stazione <span class="text-danger">*</span></label>
                                            <select name="stops[{{ $i }}][station_id]" class="form-select"
                                                required form="tripForm">
                                                <option value="">Seleziona stazione</option>
                                                @foreach ($stations as $station)
                                                    <option value="{{ $station->id }}"
                                                        {{ $stationId == $station->id ? 'selected' : '' }}>
                                                        {{ $station->name }} ({{ $station->city }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 {{ $isFirst ? 'opacity-50' : '' }}">
                                            <label class="form-label">Arrivo</label>
                                            <input type="time" name="stops[{{ $i }}][arrival_time]"
                                                class="form-control" value="{{ $arrivalTime }}"
                                                {{ $isFirst ? 'readonly' : '' }} form="tripForm">
                                        </div>
                                        <div class="col-md-2 {{ $isLast ? 'opacity-50' : '' }}">
                                            <label class="form-label">Partenza</label>
                                            <input type="time" name="stops[{{ $i }}][departure_time]"
                                                class="form-control" value="{{ $departureTime }}"
                                                {{ $isLast ? 'readonly' : '' }} form="tripForm">
                                        </div>
                                        <div class="col-md-4 {{ $isFirst ? 'opacity-50' : '' }}">
                                            <label class="form-label">Prezzo dalla partenza (€) <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" name="stops[{{ $i }}][price_from_origin]"
                                                class="form-control" step="0.01" min="0"
                                                value="{{ $priceFromOrigin }}" {{ $isFirst ? 'readonly' : '' }} required
                                                form="tripForm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor

                        <div class="text-muted small mt-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Tutte le fermate sono obbligatorie. Per modificare il numero di fermate, usa il pannello "Numero
                            Fermate" a sinistra.
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mb-4">
                    <a href="{{ route('admin.trips.index') }}" class="btn btn-outline-secondary">Annulla</a>
                    <button type="submit" class="btn btn-trenitaly" form="tripForm">
                        <i class="bi bi-check-lg me-1"></i>Aggiorna Viaggio
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main form -->
    <form method="POST" action="{{ route('admin.trips.update', $trip) }}" id="tripForm">
        @csrf
        @method('PUT')
    </form>

    <style>
        .bg-trenitaly {
            background-color: #c62828 !important;
        }
    </style>
@endsection
