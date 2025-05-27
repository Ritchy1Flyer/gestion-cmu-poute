// deleteConfirmation.js
import Swal from 'sweetalert2';

export function confirmDelete(userId) {
    Swal.fire({
        title: 'Êtes-vous sûr?',
        text: "Vous ne pourrez pas revenir en arrière!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0ca678',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimez-le!',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + userId).submit();
            Swal.fire(
                'Supprimé!',
                'L\'utilisateur a été supprimé.',
                'success'
            );
        }
    });
}

document.addEventListener('DOMContentLoaded', (event) => {
    // Attachez l'événement à tous les boutons de suppression
    document.querySelectorAll('.dropdown-item.text-danger').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.closest('form').id.replace('deleteForm', '');
            confirmDelete(userId);
        });
    });
});




