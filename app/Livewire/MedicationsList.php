<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Medicaments;

class MedicationsList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $availabilityFilter = '';
    public $prescriptionFilter = '';
    public $perPage = 20;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'availabilityFilter' => ['except' => ''],
        'prescriptionFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingAvailabilityFilter()
    {
        $this->resetPage();
    }

    public function updatingPrescriptionFilter()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'categoryFilter', 'availabilityFilter', 'prescriptionFilter']);
        $this->resetPage();
    }

    public function deleteMedication($medicationId)
    {
        try {
            $medication = Medicaments::findOrFail($medicationId);
            $medication->delete();

            session()->flash('success', 'Médicament supprimé avec succès.');

            // Émettre un événement pour fermer le modal
            $this->dispatch('medicationDeleted');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la suppression du médicament.');
        }
    }

    public function render()
    {
        $query = Medicaments::query();

        // Recherche
        if (!empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom_commercial', 'like', "%{$search}%")
                    ->orWhere('dci_principe_actif', 'like', "%{$search}%")
                    ->orWhere('classe_therapeutique', 'like', "%{$search}%")
                    ->orWhere('sous_classe', 'like', "%{$search}%")
                    ->orWhere('forme_galenique', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if (!empty($this->categoryFilter)) {
            $query->where('classe_therapeutique', $this->categoryFilter);
        }

        // Filtre par disponibilité
        if (!empty($this->availabilityFilter)) {
            if ($this->availabilityFilter === 'available') {
                $query->where('is_available', true);
            } elseif ($this->availabilityFilter === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        // Filtre par prescription
        if (!empty($this->prescriptionFilter)) {
            if ($this->prescriptionFilter === 'required') {
                $query->where('requires_prescription', true);
            } elseif ($this->prescriptionFilter === 'not_required') {
                $query->where('requires_prescription', false);
            }
        }

        $medications = $query->orderBy('nom_commercial')->paginate($this->perPage);

        // Statistiques
        $stats = [
            'total' => Medicaments::count(),
            'available' => Medicaments::where('is_available', true)->count(),
            'unavailable' => Medicaments::where('is_available', false)->count(),
        ];

        // Catégories pour le filtre
        $categories = Medicaments::distinct()
            ->pluck('classe_therapeutique')
            ->filter()
            ->sort()
            ->values();

        return view('livewire.medications-list', compact('medications', 'categories', 'stats'));
    }
}
