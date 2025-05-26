                                    @forelse($users as $user)
                                            <tr>
                                                <td>
                                                    <input class="form-check-input m-0 align-middle table-selectable-check"
                                                        type="checkbox" aria-label="Select user">
                                                </td>
                                                <td>{{ $user->nom }}</span></td>
                                                <td>{{ $user->prenom }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->profil->value }}</td>
                                                <td class="sort-date">{{ $user->created_at->format('d/m/Y H:i:s') }}</td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        <div class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                             data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                               <a class="dropdown-item edit-user-btn text-success" 
                                                                href="#" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#modal-edit-user"
                                                                data-id="{{ $user->id }}">
                                                                Modifier
                                                                </a>
                                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger">Supprimer</button> 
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