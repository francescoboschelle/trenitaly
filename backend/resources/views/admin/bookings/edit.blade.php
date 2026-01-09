@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="fs-4 text-secondary my-4">
            <i class="bi bi-pencil me-2"></i>{{ __('Modifica Prenotazione') }}
        </h2>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-ticket-perforated me-2"></i>Codice: <strong>{{ $booking->booking_code }}</strong>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="user_id" class="form-label">Utente <span class="text-danger">*</span></label>
                                <select name="user_id" id="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror" required>
                                    <option value="">Seleziona un utente</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="trip_id" class="form-label">Viaggio <span class="text-danger">*</span></label>
                                <select name="trip_id" id="trip_id"
                                    class="form-select @error('trip_id') is-invalid @enderror" required>
                                    <option value="">Seleziona un viaggio</option>
                                    @foreach ($trips as $trip)
                                        <option value="{{ $trip->id }}"
                                            {{ old('trip_id', $booking->trip_id) == $trip->id ? 'selected' : '' }}>
                                            {{ $trip->trip_date->format('d/m/Y') }} -
                                            {{ $trip->train->train_code }} ({{ $trip->train->type }}) -
                                            {{ $trip->stations->first()?->name }} → {{ $trip->stations->last()?->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('trip_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="departure_station_id" class="form-label">Stazione Partenza <span
                                            class="text-danger">*</span></label>
                                    <select name="departure_station_id" id="departure_station_id"
                                        class="form-select @error('departure_station_id') is-invalid @enderror" required>
                                        <option value="">Seleziona stazione</option>
                                        @foreach ($stations as $station)
                                            <option value="{{ $station->id }}"
                                                {{ old('departure_station_id', $booking->departure_station_id) == $station->id ? 'selected' : '' }}>
                                                {{ $station->name }} ({{ $station->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('departure_station_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="arrival_station_id" class="form-label">Stazione Arrivo <span
                                            class="text-danger">*</span></label>
                                    <select name="arrival_station_id" id="arrival_station_id"
                                        class="form-select @error('arrival_station_id') is-invalid @enderror" required>
                                        <option value="">Seleziona stazione</option>
                                        @foreach ($stations as $station)
                                            <option value="{{ $station->id }}"
                                                {{ old('arrival_station_id', $booking->arrival_station_id) == $station->id ? 'selected' : '' }}>
                                                {{ $station->name }} ({{ $station->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('arrival_station_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="passengers" class="form-label">Passeggeri <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="passengers" id="passengers"
                                        value="{{ old('passengers', $booking->passengers) }}" min="1" max="9"
                                        class="form-control @error('passengers') is-invalid @enderror" required>
                                    @error('passengers')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="class" class="form-label">Classe <span
                                            class="text-danger">*</span></label>
                                    <select name="class" id="class"
                                        class="form-select @error('class') is-invalid @enderror" required>
                                        <option value="second"
                                            {{ old('class', $booking->class) == 'second' ? 'selected' : '' }}>Seconda
                                            Classe</option>
                                        <option value="first"
                                            {{ old('class', $booking->class) == 'first' ? 'selected' : '' }}>Prima Classe
                                        </option>
                                    </select>
                                    @error('class')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="total_price" class="form-label">Prezzo Totale (€) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="total_price" id="total_price"
                                        value="{{ old('total_price', $booking->total_price) }}" step="0.01"
                                        min="0" class="form-control @error('total_price') is-invalid @enderror"
                                        required>
                                    @error('total_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Stato <span class="text-danger">*</span></label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="confirmed"
                                        {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confermato
                                    </option>
                                    <option value="cancelled"
                                        {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancellato
                                    </option>
                                    <option value="completed"
                                        {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Completato
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.bookings.index') }}"
                                    class="btn btn-outline-secondary">Annulla</a>
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-check-lg me-1"></i>Aggiorna Prenotazione
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
