@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-geo-alt me-2"></i>{{ __('Gestione Stazioni') }}
            </h2>
            <a href="{{ route('admin.stations.create') }}" class="btn btn-trenitaly">
                <i class="bi bi-plus-lg me-1"></i>Nuova Stazione
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Città</th>
                                <th>Regione</th>
                                <th>Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stations as $station)
                                <tr>
                                    <td><strong>{{ $station->name }}</strong></td>
                                    <td>{{ $station->city }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $station->region ?? 'N/D' }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.stations.show', $station) }}"
                                            class="btn btn-sm btn-outline-primary" title="Visualizza">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.stations.edit', $station) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Modifica">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.stations.destroy', $station) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Sei sicuro di voler eliminare questa stazione?')">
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
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Nessuna stazione trovata.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center flex-column mt-3">
                    {{ $stations->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
