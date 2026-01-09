@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h2 class="mt-2">Accedi a Trenitaly</h2>
                    <p class="text-muted">Area riservata agli amministratori</p>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-trenitaly text-white">
                        <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Login') }}
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('login') }}">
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

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="current-password" placeholder="••••••••">
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">{{ __('Ricordami') }}</label>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Accedi') }}
                                </button>
                            </div>

                            @if (Route::has('password.request'))
                                <div class="text-center mt-3">
                                    <a class="text-muted small" href="{{ route('password.request') }}">
                                        <i class="bi bi-question-circle me-1"></i>{{ __('Password dimenticata?') }}
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                @if (Route::has('register'))
                    <div class="text-center mt-3">
                        <span class="text-muted">Non hai un account?</span>
                        <a href="{{ route('register') }}" class="text-trenitaly">Registrati</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
