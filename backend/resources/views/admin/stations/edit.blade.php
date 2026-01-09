@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="fs-4 text-secondary my-4">
            <i class="bi bi-pencil me-2"></i>{{ __('Modifica Stazione') }}: {{ $station->name }}
        </h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.stations.update', $station) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Nome Stazione</label>
                                <input type="text" name="name" id="name"
                                    value="{{ old('name', $station->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="city" class="form-label">Città</label>
                                <input type="text" name="city" id="city"
                                    value="{{ old('city', $station->city) }}"
                                    class="form-control @error('city') is-invalid @enderror" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="region" class="form-label">Regione</label>
                                <select name="region" id="region"
                                    class="form-select @error('region') is-invalid @enderror">
                                    <option value="">Seleziona regione</option>
                                    @foreach (['Abruzzo', 'Basilicata', 'Calabria', 'Campania', 'Emilia-Romagna', 'Friuli-Venezia Giulia', 'Lazio', 'Liguria', 'Lombardia', 'Marche', 'Molise', 'Piemonte', 'Puglia', 'Sardegna', 'Sicilia', 'Toscana', 'Trentino-Alto Adige', 'Umbria', "Valle d'Aosta", 'Veneto'] as $region)
                                        <option value="{{ $region }}"
                                            {{ old('region', $station->region) == $region ? 'selected' : '' }}>
                                            {{ $region }}</option>
                                    @endforeach
                                </select>
                                @error('region')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Indirizzo (opzionale)</label>
                                <input type="text" name="address" id="address"
                                    value="{{ old('address', $station->address) }}"
                                    class="form-control @error('address') is-invalid @enderror">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('admin.stations.index') }}" class="btn btn-outline-secondary">Annulla</a>
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-check-lg me-1"></i>Aggiorna Stazione
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
