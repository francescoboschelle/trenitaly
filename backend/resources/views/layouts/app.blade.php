<!doctype html>
<html lang="it">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Trenitaly') }} - Admin</title>

        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

        <!-- Vite -->
        @vite(['resources/js/app.js'])

        <style>
            :root {
                --trenitaly-red: #c62828;
                --trenitaly-red-dark: #8e0000;
            }

            .navbar-trenitaly {
                background-color: var(--trenitaly-red) !important;
            }

            .navbar-trenitaly .navbar-brand,
            .navbar-trenitaly .nav-link {
                color: white !important;
            }

            .navbar-trenitaly .nav-link:hover {
                color: rgba(255, 255, 255, 0.8) !important;
            }

            .btn-trenitaly {
                background-color: var(--trenitaly-red);
                border-color: var(--trenitaly-red);
                color: white;
            }

            .btn-trenitaly:hover {
                background-color: var(--trenitaly-red-dark);
                border-color: var(--trenitaly-red-dark);
                color: white;
            }

            .text-trenitaly {
                color: var(--trenitaly-red);
            }

            .bg-trenitaly {
                background-color: var(--trenitaly-red) !important;
            }
        </style>
    </head>

    <body>
        <div id="app">
            <nav class="navbar navbar-expand-md navbar-dark navbar-trenitaly shadow-sm">
                <div class="container">
                    <a class="navbar-brand d-flex align-items-center" href="{{ url('/dashboard') }}">
                        <i class="bi bi-train-front me-2"></i>
                        <span>Trenitaly Admin</span>
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto">
                            @auth
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.trains.*') ? 'active' : '' }}"
                                        href="{{ route('admin.trains.index') }}">
                                        <i class="bi bi-train-front me-1"></i>{{ __('Treni') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.stations.*') ? 'active' : '' }}"
                                        href="{{ route('admin.stations.index') }}">
                                        <i class="bi bi-geo-alt me-1"></i>{{ __('Stazioni') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.trips.*') ? 'active' : '' }}"
                                        href="{{ route('admin.trips.index') }}">
                                        <i class="bi bi-calendar-check me-1"></i>{{ __('Viaggi') }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                                        href="{{ route('admin.bookings.index') }}">
                                        <i class="bi bi-ticket-perforated me-1"></i>{{ __('Prenotazioni') }}
                                    </a>
                                </li>
                            @endauth
                        </ul>

                        <ul class="navbar-nav ms-auto">
                            @guest
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                    </li>
                                @endif
                            @else
                                <li class="nav-item dropdown">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ url('dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i>{{ __('Dashboard') }}
                                        </a>
                                        <a class="dropdown-item" href="{{ url('profile') }}">
                                            <i class="bi bi-person me-2"></i>{{ __('Profilo') }}
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>

            <main>
                @yield('content')
            </main>
        </div>
    </body>

</html>
