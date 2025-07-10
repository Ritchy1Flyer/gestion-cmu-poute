<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PasswordResetRequest;

class PasswordRequestsList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $perPage = 10;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter']);
        $this->resetPage();
    }

    public function approveRequest($requestId)
    {
        try {
            $passwordRequest = PasswordResetRequest::findOrFail($requestId);
            $passwordRequest->update(['status' => 'approved']);

            session()->flash('success', 'Demande approuvée avec succès.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de l\'approbation de la demande.');
        }
    }

    public function rejectRequest($requestId)
    {
        try {
            $passwordRequest = PasswordResetRequest::findOrFail($requestId);
            $passwordRequest->update(['status' => 'rejected']);

            session()->flash('success', 'Demande rejetée avec succès.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors du rejet de la demande.');
        }
    }

    public function deleteRequest($requestId)
    {
        try {
            $passwordRequest = PasswordResetRequest::findOrFail($requestId);
            $passwordRequest->delete();

            session()->flash('success', 'Demande supprimée avec succès.');

            // Émettre un événement pour fermer le modal
            $this->dispatch('requestDeleted');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la suppression de la demande.');
        }
    }

    public function render()
    {
        $query = PasswordResetRequest::query()->with('user');

        // Filtre par statut
        if (!empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        // Recherche
        if (!empty($this->search)) {
            $search = $this->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('nom', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ["%{$search}%"]);
            });
        }

        $requests = $query->orderBy('requested_at', 'desc')->paginate($this->perPage);

        // Statistiques
        $stats = [
            'total' => PasswordResetRequest::count(),
            'pending' => PasswordResetRequest::where('status', 'pending')->count(),
            'approved' => PasswordResetRequest::where('status', 'approved')->count(),
            'rejected' => PasswordResetRequest::where('status', 'rejected')->count(),
        ];

        // Statuts disponibles
        $statuses = [
            'pending' => 'En attente',
            'approved' => 'Approuvée',
            'rejected' => 'Rejetée',
        ];

        return view('livewire.password-requests-list', compact('requests', 'stats', 'statuses'));
    }
}
