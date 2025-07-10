@extends('layouts.default-dasbord')

@section('title', 'Gestion des utilisateurs')

@section('contenu')


    <!-- Composant Livewire -->
    @livewire('users-list')

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="modal-title">Êtes-vous sûr ?</div>
                    <div>Cette action supprimera définitivement l'utilisateur et toutes ses données.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto"
                        data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script>
        function deleteUser(userId) {
            console.log('Tentative de suppression de l\'utilisateur:', userId);

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            const form = document.getElementById('deleteForm');

            // Construire l'URL avec la route Laravel
            const deleteUrl = "{{ route('admin.users.destroy', ':id') }}".replace(':id', userId);
            console.log('URL de suppression:', deleteUrl);

            form.action = deleteUrl;
            modal.show();
        }
    </script>

@endsection
