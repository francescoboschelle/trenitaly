@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="fs-4 text-secondary my-4">
            <i class="bi bi-pencil me-2"></i>{{ __('Modifica Treno') }}: {{ $train->train_code }}
        </h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.trains.update', $train) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="train_code" class="form-label">Codice Treno</label>
                                <input type="text" name="train_code" id="train_code"
                                    value="{{ old('train_code', $train->train_code) }}"
                                    class="form-control @error('train_code') is-invalid @enderror" required>
                                @error('train_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="company" class="form-label">Compagnia</label>
                                <select name="company" id="company"
                                    class="form-select @error('company') is-invalid @enderror" required>
                                    <option value="Trenitalia"
                                        {{ old('company', $train->company) == 'Trenitalia' ? 'selected' : '' }}>Trenitalia
                                    </option>
                                    <option value="Italo"
                                        {{ old('company', $train->company) == 'Italo' ? 'selected' : '' }}>Italo</option>
                                    <option value="Trenord"
                                        {{ old('company', $train->company) == 'Trenord' ? 'selected' : '' }}>Trenord
                                    </option>
                                </select>
                                @error('company')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="type" class="form-label">Tipo</label>
                                <select name="type" id="type"
                                    class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="Frecciarossa"
                                        {{ old('type', $train->type) == 'Frecciarossa' ? 'selected' : '' }}>Frecciarossa
                                    </option>
                                    <option value="Frecciargento"
                                        {{ old('type', $train->type) == 'Frecciargento' ? 'selected' : '' }}>Frecciargento
                                    </option>
                                    <option value="Frecciabianca"
                                        {{ old('type', $train->type) == 'Frecciabianca' ? 'selected' : '' }}>Frecciabianca
                                    </option>
                                    <option value="Intercity"
                                        {{ old('type', $train->type) == 'Intercity' ? 'selected' : '' }}>Intercity</option>
                                    <option value="Regionale"
                                        {{ old('type', $train->type) == 'Regionale' ? 'selected' : '' }}>Regionale</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="carriages" class="form-label">Numero Carrozze</label>
                                <input type="number" name="carriages" id="carriages"
                                    value="{{ old('carriages', $train->carriages) }}" min="1" max="20"
                                    class="form-control @error('carriages') is-invalid @enderror" required>
                                @error('carriages')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="total_seats" class="form-label">Posti Totali</label>
                                <input type="number" name="total_seats" id="total_seats"
                                    value="{{ old('total_seats', $train->total_seats) }}" min="1"
                                    class="form-control @error('total_seats') is-invalid @enderror" required>
                                @error('total_seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('admin.trains.index') }}" class="btn btn-outline-secondary">Annulla</a>
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-check-lg me-1"></i>Aggiorna Treno
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
