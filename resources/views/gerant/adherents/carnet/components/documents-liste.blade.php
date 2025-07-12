<div class="table-responsive">
    <table class="table table-vcenter table-nowrap card-table">
        <thead class="bg-light">
            <tr>
                <th class="text-nowrap">Bénéficiaire</th>
                <th class="text-nowrap">Date Émission</th>
                <th class="text-nowrap">Date Expiration</th>
                <th class="text-nowrap">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $document)
                <tr>
                    <td class="align-middle">
                        {{ $document->beneficiare->user->nom_complet ?? 'Nom Prénom' }}
                    </td>
                    <td class="align-middle">
                        {{ $document->date_emission?->format('d/m/Y') ?? 'N/A' }}
                    </td>
                    <td class="align-middle">
                        {{ $document->date_expiration?->format('d/m/Y') ?? 'N/A' }}
                    </td>
                    <td class="align-middle">
                        <span class="badge {{ $document->is_actif ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($document->statut) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-5">
                        <div class="empty">
                            <div class="empty-img">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="64" height="64"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                                    <path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2z"></path>
                                </svg>
                            </div>
                            <p class="empty-title">Aucun(e) {{ $type }} trouvé(e)</p>
                            <p class="empty-subtitle text-muted">Aucune demande n’a été effectuée pour ce type.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
