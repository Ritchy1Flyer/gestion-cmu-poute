@forelse ($adherents as $adherent)
    <tr>
        <td>{{ $adherent->user->nom }}</span></td>
        <td>{{ $adherent->user->prenom }}</td>
        <td>{{ $adherent->user->email }}</td>
        <td>{{ $adherent->date_naissance }}</td>
        <td>{{ $adherent->lieu_naissance }}</td>
        <td>{{ $adherent->code_beneficiaire }}</td>
        <td class="sort-date">{{ $adherent->date_entree }}</td>
        <td>
            <div class="btn-list flex-nowrap">
                <div class="dropdown">
                    <button class="btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">Actions</button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item edit-user-btn text-success" href="#" data-bs-toggle="modal"
                            data-bs-target="#modal-edit-user" data-id="">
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
        <td colspan="7" class="text-center py-4">Aucun utilisateur trouvé</td>
    </tr>
@endforelse
