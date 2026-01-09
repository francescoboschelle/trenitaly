@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-ticket-perforated me-2"></i>{{ __('Gestione Prenotazioni') }}
            </h2>
            <a href="{{ route('admin.bookings.create') }}" class="btn btn-trenitaly">
                <i class="bi bi-plus-lg me-1"></i>Nuova Prenotazione
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Codice Prenotazione</label>
                        <input type="text" name="booking_code" class="form-control" value="{{ request('booking_code') }}"
                            placeholder="Es: ABC12345">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Stato</label>
                        <select name="status" class="form-select">
                            <option value="">Tutti</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confermato
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancellato
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completato
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dal</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Al</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                        </button>
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Codice</th>
                                <th>Utente</th>
                                <th>Tratta</th>
                                <th>Data Viaggio</th>
                                <th>Passeggeri</th>
                                <th>Totale</th>
                                <th>Stato</th>
                                <th>Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td><strong>{{ $booking->booking_code }}</strong></td>
                                    <td>
                                        <i class="bi bi-person me-1"></i>
                                        {{ $booking->user->name }}
                                    </td>
                                    <td>
                                        <small>
                                            {{ $booking->departureStation->city }}
                                            <i class="bi bi-arrow-right mx-1"></i>
                                            {{ $booking->arrivalStation->city }}
                                        </small>
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $booking->trip->trip_date->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <i class="bi bi-people me-1"></i>
                                        {{ $booking->passengers }}
                                    </td>
                                    <td>
                                        <strong>€{{ number_format($booking->total_price, 2, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @php
                                            $statusClasses = [
                                                'confirmed' => 'bg-success',
                                                'cancelled' => 'bg-danger',
                                                'completed' => 'bg-secondary',
                                            ];
                                            $statusLabels = [
                                                'confirmed' => 'Confermato',
                                                'cancelled' => 'Cancellato',
                                                'completed' => 'Completato',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusClasses[$booking->status] ?? 'bg-secondary' }}">
                                            {{ $statusLabels[$booking->status] ?? $booking->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.bookings.show', $booking) }}"
                                            class="btn btn-sm btn-outline-primary" title="Visualizza">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.bookings.edit', $booking) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Modifica">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Sei sicuro di voler eliminare questa prenotazione?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Elimina">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Nessuna prenotazione trovata.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center flex-column mt-3">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
