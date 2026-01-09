<section>
    <header>
        <h2 class="text-secondary">
            <i class="bi bi-key me-2"></i>Aggiorna Password
        </h2>

        <p class="mt-1 text-muted">
            Assicurati che il tuo account utilizzi una password lunga e casuale per rimanere al sicuro.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="current_password" class="form-label">Password Attuale</label>
            <input class="form-control" type="password" name="current_password" id="current_password"
                autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nuova Password</label>
            <input class="form-control" type="password" name="password" id="password" autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Conferma Password</label>
            <input class="form-control" type="password" name="password_confirmation" id="password_confirmation"
                autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-trenitaly">
                <i class="bi bi-check-lg me-1"></i>Salva
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success small">
                    <i class="bi bi-check-circle me-1"></i>Salvato.
                </span>
            @endif
        </div>
    </form>
</section>
