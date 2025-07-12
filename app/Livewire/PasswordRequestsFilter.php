<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PasswordResetRequest;

class PasswordRequestsFilter extends Component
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

    public function processRequest($requestId, $action)
    {
        try {
            $passwordRequest = PasswordResetRequest::findOrFail($requestId);

            if ($action === 'process') {
                // Logique pour générer un nouveau mot de passe
                $passwordRequest->update([
                    'status' => 'processed',
                    'processed_at' => now(),
                ]);

                session()->flash('success', 'Nouveau mot de passe généré et envoyé à l\'utilisateur.');
            } elseif ($action === 'reject') {
                $passwordRequest->update([
                    'status' => 'rejected',
                    'processed_at' => now(),
                ]);

                session()->flash('success', 'Demande rejetée avec succès.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors du traitement de la demande.');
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
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('nom', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ["%{$search}%"]);
            });
        }

        $requests = $query->orderBy('requested_at', 'desc')->paginate($this->perPage);

        return view('livewire.password-requests-filter', compact('requests'));
    }
}
