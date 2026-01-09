<section>
    <header>
        <h2 class="text-secondary">
            <i class="bi bi-trash me-2"></i>Elimina Account
        </h2>

        <p class="mt-1 text-muted">
            Una volta eliminato il tuo account, tutte le sue risorse e dati saranno eliminati permanentemente. Prima di
            eliminare il tuo account, scarica eventuali dati o informazioni che desideri conservare.
        </p>
    </header>

    <!-- Modal trigger button -->
    <button type="button" class="btn btn-danger mt-3" data-bs-toggle="modal" data-bs-target="#delete-account-modal">
        <i class="bi bi-trash me-1"></i>Elimina Account
    </button>

    <!-- Modal Body -->
    <div class="modal fade" id="delete-account-modal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        role="dialog" aria-labelledby="delete-account-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="delete-account-title">
                        <i class="bi bi-exclamation-triangle me-2"></i>Elimina Account
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Chiudi"></button>
                </div>
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-body">
                        <p class="fw-bold">
                            Sei sicuro di voler eliminare il tuo account?
                        </p>
                        <p class="text-muted small">
                            Una volta eliminato il tuo account, tutte le sue risorse e dati saranno eliminati
                            permanentemente. Inserisci la tua password per confermare l'eliminazione definitiva del tuo
                            account.
                        </p>

                        <div class="mb-3">
                            <label for="delete-password" class="form-label">Password</label>
                            <input id="delete-password" name="password" type="password" class="form-control"
                                placeholder="Inserisci la tua password" required />
                            @error('password', 'userDeletion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>Annulla
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Elimina Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
