@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <h2 class="mt-2">Verifica Email</h2>
                    <p class="text-muted">Conferma il tuo indirizzo email per continuare</p>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-trenitaly text-white">
                        <i class="bi bi-envelope me-2"></i>{{ __('Verifica Indirizzo Email') }}
                    </div>

                    <div class="card-body p-4">
                        @if (session('resent'))
                            <div class="alert alert-success" role="alert">
                                <i
                                    class="bi bi-check-circle me-2"></i>{{ __('Un nuovo link di verifica è stato inviato al tuo indirizzo email.') }}
                            </div>
                        @endif

                        <div class="text-center">
                            <p class="mb-3">
                                <i class="bi bi-info-circle me-1"></i>
                                {{ __('Prima di procedere, controlla la tua email per il link di verifica.') }}
                            </p>
                            <p class="text-muted mb-4">
                                {{ __('Se non hai ricevuto l\'email') }},
                            </p>
                            <form method="POST" action="{{ route('verification.resend') }}">
                                @csrf
                                <button type="submit" class="btn btn-trenitaly">
                                    <i class="bi bi-arrow-repeat me-2"></i>{{ __('Invia nuovo link') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link text-muted">
                            <i class="bi bi-box-arrow-left me-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
