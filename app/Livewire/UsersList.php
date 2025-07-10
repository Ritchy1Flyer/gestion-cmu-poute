<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Enums\Profil;

class UsersList extends Component
{
    use WithPagination;

    public $search = '';
    public $profilFilter = '';
    public $statusFilter = '';
    public $perPage = 10;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'profilFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingProfilFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'profilFilter', 'statusFilter']);
        $this->resetPage();
    }

    public function deleteUser($userId)
    {
        try {
            $user = User::findOrFail($userId);

            // Vérifier que l'utilisateur ne se supprime pas lui-même
            if ($user->id === auth()->id()) {
                session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
                return;
            }

            $user->delete();

            session()->flash('success', 'Utilisateur supprimé avec succès.');

            // Émettre un événement pour fermer le modal
            $this->dispatch('userDeleted');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la suppression de l\'utilisateur.');
        }
    }

    public function render()
    {
        $query = User::query();

        // Recherche
        if (!empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ["%{$search}%"]);
            });
        }

        // Filtre par profil
        if (!empty($this->profilFilter)) {
            $query->where('profil', $this->profilFilter);
        }

        // Filtre par statut de vérification
        if (!empty($this->statusFilter)) {
            if ($this->statusFilter === 'verified') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        // Exclure certains profils si nécessaire
        // $query->whereNotIn('profil', [
        //     Profil::Default->value,
        //     Profil::Adherant->value,
        //     Profil::Eleve->value
        // ]);

        $users = $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        // Statistiques
        $stats = [
            'total' => User::count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
            'admins' => User::where('profil', Profil::Admin)->count(),
        ];

        // Profils pour le filtre (exclure certains profils)
        $profils = array_filter(Profil::cases(), function ($profil) {
            return !in_array($profil, [Profil::Adherant, Profil::Default]);
        });

        return view('livewire.users-list', compact('users', 'profils', 'stats'));
    }
}
