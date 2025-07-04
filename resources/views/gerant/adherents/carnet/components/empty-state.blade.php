<div class="col-12">
    <div class="empty">
        <div class="empty-img">
            <img src="{{ asset('images/empty-carnets.svg') }}" height="128" alt="Aucun carnet">
        </div>
        <p class="empty-title">Aucun carnet trouvé</p>
        <p class="empty-subtitle text-secondary">
            Il n'y a actuellement aucun carnet correspondant à vos critères de recherche.
        </p>
        <div class="empty-action">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-new-carnet">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon">
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>
                Créer le premier carnet
            </a>
        </div>
    </div>
</div>
