@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h2 class="mt-2">Recupera Password</h2>
                    <p class="text-muted">Inserisci la tua email per ricevere il link di reset</p>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-trenitaly text-white">
                        <i class="bi bi-envelope-paper me-2"></i>{{ __('Reset Password') }}
                    </div>

                    <div class="card-body p-4">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Indirizzo Email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input id="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" required autocomplete="email" autofocus
                                        placeholder="email@esempio.it">
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-send me-2"></i>{{ __('Invia Link di Reset') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-muted">
                        <i class="bi bi-arrow-left me-1"></i>Torna al login
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
