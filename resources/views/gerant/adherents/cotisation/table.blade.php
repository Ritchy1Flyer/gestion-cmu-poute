@forelse ($adherents as $adherent)
    @php
        $lastCotisation = $adherent->cotisations->sortByDesc('date_paiement')->first();
    @endphp
    <tr>
        <td>{{ $adherent->user->nom }}</td>
        <td>{{ $adherent->user->prenom }}</td>
        <td>{{ $adherent->code_beneficiaire }}</td>
        <td>
            {{ $lastCotisation?->periodicite ?? '—' }}
        </td>
        <td>
            {{ $lastCotisation ? number_format($lastCotisation->montant, 0, ',', ' ') . ' F' : '—' }}
        </td>

        <td>
            {{ $lastCotisation?->typePaiement ?? '—' }}
        </td>
        <td class="sort-date">
            {{ $lastCotisation?->date_paiement ? \Carbon\Carbon::parse($lastCotisation->date_paiement) : '—' }}
        </td>
        <td class="sort-date">
            @if ($lastCotisation)
                @if ($lastCotisation->status === 'payé')
                    <span class="badge bg-success">Payé</span>
                @else
                    <span class="badge bg-danger">Expiré</span>
                @endif
            @else
                <span class="badge bg-secondary">Aucune</span>
            @endif
        </td>
        <td></td>
        <td>
            <div class="btn-list flex-nowrap">
                <div class="dropdown">
                    <button class="btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">Actions</button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item edit-user-btn text-success" href="#" data-bs-toggle="modal"
                            data-bs-target="#modal-edit-user" data-id="{{ $adherent->id }}">
                            Modifier
                        </a>
                        <form action="" method="POST" id="deleteForm">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="dropdown-item text-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="9" class="text-center py-4">Aucun adhérent trouvé</td>
    </tr>
@endforelse
