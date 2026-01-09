@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="fs-4 text-secondary my-4">
            <i class="bi bi-plus-circle me-2"></i>{{ __('Nuovo Treno') }}
        </h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.trains.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="train_code" class="form-label">Codice Treno</label>
                                <input type="text" name="train_code" id="train_code" value="{{ old('train_code') }}"
                                    class="form-control @error('train_code') is-invalid @enderror" required>
                                @error('train_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="company" class="form-label">Compagnia</label>
                                <select name="company" id="company"
                                    class="form-select @error('company') is-invalid @enderror" required>
                                    <option value="">Seleziona compagnia</option>
                                    <option value="Trenitalia" {{ old('company') == 'Trenitalia' ? 'selected' : '' }}>
                                        Trenitalia</option>
                                    <option value="Italo" {{ old('company') == 'Italo' ? 'selected' : '' }}>Italo</option>
                                    <option value="Trenord" {{ old('company') == 'Trenord' ? 'selected' : '' }}>Trenord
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
                                    <option value="">Seleziona tipo</option>
                                    <option value="Frecciarossa" {{ old('type') == 'Frecciarossa' ? 'selected' : '' }}>
                                        Frecciarossa</option>
                                    <option value="Frecciargento" {{ old('type') == 'Frecciargento' ? 'selected' : '' }}>
                                        Frecciargento</option>
                                    <option value="Frecciabianca" {{ old('type') == 'Frecciabianca' ? 'selected' : '' }}>
                                        Frecciabianca</option>
                                    <option value="Intercity" {{ old('type') == 'Intercity' ? 'selected' : '' }}>Intercity
                                    </option>
                                    <option value="Regionale" {{ old('type') == 'Regionale' ? 'selected' : '' }}>Regionale
                                    </option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="carriages" class="form-label">Numero Carrozze</label>
                                <input type="number" name="carriages" id="carriages" value="{{ old('carriages', 8) }}"
                                    min="1" max="20"
                                    class="form-control @error('carriages') is-invalid @enderror" required>
                                @error('carriages')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="total_seats" class="form-label">Posti Totali</label>
                                <input type="number" name="total_seats" id="total_seats"
                                    value="{{ old('total_seats', 500) }}" min="1"
                                    class="form-control @error('total_seats') is-invalid @enderror" required>
                                @error('total_seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('admin.trains.index') }}" class="btn btn-outline-secondary">Annulla</a>
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-check-lg me-1"></i>Crea Treno
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
