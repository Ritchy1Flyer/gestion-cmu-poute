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
                @if ($lastCotisation->statut === 'payé')
                    <span class="badge bg-success">Payé</span>
                @else
                    <span class="badge bg-danger">Expiré</span>
                @endif
            @else
                <span class="badge bg-secondary">Aucune</span>
            @endif
        </td>
        <td>
            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal-infos"
                data-adherent-id="{{ $adherent->id }}" onclick="loadAdherentInfo({{ $adherent->id }})">
                Infos
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="9" class="text-center py-4">Aucun adhérent trouvé</td>
    </tr>
@endforelse
