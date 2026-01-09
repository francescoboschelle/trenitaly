@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h2 class="fs-4 text-secondary mb-0">
                <i class="bi bi-train-front me-2"></i>{{ __('Gestione Treni') }}
            </h2>
            <a href="{{ route('admin.trains.create') }}" class="btn btn-trenitaly">
                <i class="bi bi-plus-lg me-1"></i>Nuovo Treno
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
                                <th>Codice</th>
                                <th>Compagnia</th>
                                <th>Tipo</th>
                                <th>Carrozze</th>
                                <th>Posti</th>
                                <th>Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($trains as $train)
                                <tr>
                                    <td><strong>{{ $train->train_code }}</strong></td>
                                    <td>{{ $train->company }}</td>
                                    <td>
                                        <span class="badge bg-danger">{{ $train->type }}</span>
                                    </td>
                                    <td>{{ $train->carriages }}</td>
                                    <td>{{ $train->total_seats }}</td>
                                    <td>
                                        <a href="{{ route('admin.trains.show', $train) }}"
                                            class="btn btn-sm btn-outline-primary" title="Visualizza">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.trains.edit', $train) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Modifica">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.trains.destroy', $train) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Sei sicuro di voler eliminare questo treno?')">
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
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Nessun treno trovato.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center flex-column mt-3">
                    {{ $trains->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
