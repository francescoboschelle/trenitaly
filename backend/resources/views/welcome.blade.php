@extends('layouts.app')
@section('content')
    <div class="jumbotron p-5 mb-4" style="background: linear-gradient(135deg, #c62828 0%, #8e0000 100%);">
        <div class="container py-5 text-white">
            <div class="d-flex align-items-center mb-4">
                <i class="bi bi-train-front display-4 me-3"></i>
                <h1 class="display-5 fw-bold mb-0">Trenitaly Admin</h1>
            </div>

            <p class="col-md-8 fs-4">
                Sistema di gestione per il backoffice di Trenitaly. Gestisci treni, stazioni e viaggi in modo semplice e
                veloce.
            </p>

            @guest
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Accedi
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Registrati
                        </a>
                    @endif
                </div>
            @else
                <a href="{{ url('/dashboard') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-speedometer2 me-2"></i>Vai alla Dashboard
                </a>
            @endguest
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center border-0">
                    <div class="card-body">
                        <i class="bi bi-train-front display-4 text-trenitaly mb-3"></i>
                        <h5 class="card-title">Gestione Treni</h5>
                        <p class="card-text text-muted">Aggiungi, modifica ed elimina treni dalla flotta. Gestisci codici,
                            tipi e capacità.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center border-0">
                    <div class="card-body">
                        <i class="bi bi-geo-alt display-4 text-trenitaly mb-3"></i>
                        <h5 class="card-title">Gestione Stazioni</h5>
                        <p class="card-text text-muted">Configura le stazioni ferroviarie italiane con città, regione e
                            indirizzo.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center border-0">
                    <div class="card-body">
                        <i class="bi bi-calendar-check display-4 text-trenitaly mb-3"></i>
                        <h5 class="card-title">Gestione Viaggi</h5>
                        <p class="card-text text-muted">Pianifica i viaggi con orari, fermate e prezzi per ogni tratta.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
