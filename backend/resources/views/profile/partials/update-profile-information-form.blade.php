<section>
    <header>
        <h2 class="text-secondary">
            <i class="bi bi-person-circle me-2"></i>Informazioni Profilo
        </h2>

        <p class="mt-1 text-muted">
            Aggiorna le informazioni del tuo profilo e l'indirizzo email.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input class="form-control" type="text" name="name" id="name" autocomplete="name"
                value="{{ old('name', $user->name) }}" required autofocus>
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control"
                value="{{ old('email', $user->email) }}" required autocomplete="username" />

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-muted small">
                        <i class="bi bi-exclamation-circle me-1"></i>Il tuo indirizzo email non è verificato.
                        <button form="send-verification" class="btn btn-link btn-sm p-0">
                            Clicca qui per inviare nuovamente l'email di verifica.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-success small">
                            <i class="bi bi-check-circle me-1"></i>Un nuovo link di verifica è stato inviato al tuo
                            indirizzo email.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-trenitaly" type="submit">
                <i class="bi bi-check-lg me-1"></i>Salva
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small">
                    <i class="bi bi-check-circle me-1"></i>Salvato.
                </span>
            @endif
        </div>
    </form>
</section>
