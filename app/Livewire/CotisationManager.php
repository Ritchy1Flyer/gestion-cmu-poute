<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Adherent;
use App\Models\Cotisation;
use App\Models\Carnet;
use App\Enums\Cotisations\PeriodiciteCotisation;
use App\Services\ExportService;
use Carbon\Carbon;

class CotisationManager extends Component
{
    use WithPagination;

    // Filtres
    public $search = '';
    public $filterCarnet = '';
    public $filterPeriodicite = '';
    public $filterStatut = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $perPage = 15;
    public $showFilters = false;

    // Sélection multiple
    public $selectAll = false;
    public $selectedIds = [];

    // Tri
    public $sortColumn = 'nom';
    public $sortDirection = 'asc';

    // Expansion des lignes
    public $expandedRows = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCarnet' => ['except' => ''],
        'filterPeriodicite' => ['except' => ''],
        'filterStatut' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function mount()
    {
        $this->resetPage();
    }

    // Méthodes de mise à jour des filtres
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingFilterCarnet()
    {
        $this->resetPage();
    }
    public function updatingFilterPeriodicite()
    {
        $this->resetPage();
    }
    public function updatingFilterStatut()
    {
        $this->resetPage();
    }
    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }
    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function resetAllFilters()
    {
        $this->reset([
            'search',
            'filterCarnet',
            'filterPeriodicite',
            'filterStatut',
            'filterDateFrom',
            'filterDateTo',
            'selectedIds',
            'selectAll'
        ]);
        $this->resetPage();
    }

    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedIds = $this->getAdherentsQuery()->pluck('adherents.id')->toArray();
        } else {
            $this->selectedIds = [];
        }
    }

    public function toggleCotisationsView($adherentId)
    {
        if (in_array($adherentId, $this->expandedRows)) {
            $this->expandedRows = array_diff($this->expandedRows, [$adherentId]);
        } else {
            $this->expandedRows[] = $adherentId;
        }
    }

    public function deleteCotisation($cotisationId)
    {
        try {
            Cotisation::findOrFail($cotisationId)->delete();
            session()->flash('success', 'Cotisation supprimée avec succès.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la suppression.');
        }
    }

    public function deleteSelected()
    {
        if (empty($this->selectedIds)) {
            session()->flash('error', 'Aucun élément sélectionné.');
            return;
        }

        try {
            Cotisation::whereIn('user_id', $this->selectedIds)->delete();
            session()->flash('success', count($this->selectedIds) . ' cotisations supprimées.');
            $this->selectedIds = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la suppression.');
        }
    }

    // Dans les méthodes d'export, ajoutez la gestion d'erreurs :

    public function exportToPdf()
    {
        try {
            $exportService = app(ExportService::class);
            $filters = $this->getFiltersArray();

            $filePath = $exportService->exportCotisationsToPdf($this->selectedIds, $filters);

            // Utiliser la nouvelle syntaxe Laravel 11 pour les téléchargements
            return response()->download(storage_path('app/' . $filePath))
                ->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Erreur lors de l\'export PDF: ' . $e->getMessage()
            ]);
        }
    }

    public function exportToExcel()
    {
        try {
            $exportService = app(ExportService::class);
            $filters = $this->getFiltersArray();

            $filePath = $exportService->exportCotisationsToExcel($this->selectedIds, $filters);

            return response()->download(storage_path('app/' . $filePath))
                ->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Erreur lors de l\'export Excel: ' . $e->getMessage()
            ]);
        }
    }

    public function exportToCsv()
    {
        try {
            $exportService = app(ExportService::class);
            $filters = $this->getFiltersArray();

            $filePath = $exportService->exportCotisationsToCsv($this->selectedIds, $filters);

            return response()->download(storage_path('app/' . $filePath))
                ->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Erreur lors de l\'export CSV: ' . $e->getMessage()
            ]);
        }
    }


    public function exportSelected()
    {
        if (empty($this->selectedIds)) {
            session()->flash('error', 'Aucun élément sélectionné.');
            return;
        }

        $this->exportToExcel();
    }

    private function getFiltersArray()
    {
        return [
            'search' => $this->search,
            'carnet' => $this->filterCarnet,
            'periodicite' => $this->filterPeriodicite,
            'statut' => $this->filterStatut,
            'date_from' => $this->filterDateFrom,
            'date_to' => $this->filterDateTo,
        ];
    }

    private function getAdherentsQuery()
    {
        $query = Adherent::with(['user', 'carnet', 'cotisations' => function ($q) {
            $q->orderBy('date_paiement', 'desc');
        }])->join('users', 'adherents.user_id', '=', 'users.id');

        // Application des filtres
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('users.nom', 'like', '%' . $this->search . '%')
                    ->orWhere('users.prenom', 'like', '%' . $this->search . '%')
                    ->orWhere('users.email', 'like', '%' . $this->search . '%')
                    ->orWhere('adherents.code_beneficiaire', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterCarnet) {
            $query->where('adherents.carnet_id', $this->filterCarnet);
        }

        if ($this->filterPeriodicite) {
            $query->whereHas('cotisations', function ($q) {
                $q->where('periodicite', $this->filterPeriodicite);
            });
        }

        if ($this->filterStatut) {
            $this->applyStatusFilter($query);
        }

        if ($this->filterDateFrom) {
            $query->whereHas('cotisations', function ($q) {
                $q->where('date_paiement', '>=', $this->filterDateFrom);
            });
        }

        if ($this->filterDateTo) {
            $query->whereHas('cotisations', function ($q) {
                $q->where('date_paiement', '<=', $this->filterDateTo);
            });
        }

        // Tri
        $this->applySorting($query);

        return $query->select([
            'adherents.*',
            'users.nom',
            'users.prenom',
            'users.email'
        ])->distinct();
    }

    private function applyStatusFilter($query)
    {
        switch ($this->filterStatut) {
            case 'aucune':
                $query->doesntHave('cotisations');
                break;
            case 'paye':
                $query->whereHas('cotisations', function ($q) {
                    $q->whereRaw('
                        CASE 
                            WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) > NOW()
                            WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) > NOW()
                            ELSE false
                        END
                    ');
                });
                break;
            case 'expire':
                $query->whereHas('cotisations', function ($q) {
                    $q->whereRaw('
                        CASE 
                            WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                            WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                            ELSE true
                        END
                    ');
                });
                break;
        }
    }

    private function applySorting($query)
    {
        switch ($this->sortColumn) {
            case 'nom':
                $query->orderBy('users.nom', $this->sortDirection);
                break;
            case 'prenom':
                $query->orderBy('users.prenom', $this->sortDirection);
                break;
            case 'email':
                $query->orderBy('users.email', $this->sortDirection);
                break;
            case 'code_beneficiaire':
                $query->orderBy('adherents.code_beneficiaire', $this->sortDirection);
                break;
            default:
                $query->orderBy('users.nom', 'asc');
        }
    }

    public function getStatsProperty()
    {
        $totalAdherents = Adherent::count();
        $totalCotisations = Cotisation::count();
        $montantTotal = Cotisation::sum('montant');

        $cotisationsExpires = Cotisation::whereRaw('
            CASE 
                WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                ELSE true
            END
        ')->count();

        return [
            'total_adherents' => $totalAdherents,
            'total_cotisations' => $totalCotisations,
            'montant_total' => $montantTotal,
            'cotisations_expires' => $cotisationsExpires,
            'taux_expiration' => $totalCotisations > 0 ? round(($cotisationsExpires / $totalCotisations) * 100, 1) : 0,
        ];
    }

    public function render()
    {
        $adherents = $this->getAdherentsQuery()->paginate($this->perPage);
        $carnets = Carnet::with('adherentPrincipal.user')->get();
        $periodicites = PeriodiciteCotisation::cases();

        return view('livewire.cotisation-manager', [
            'adherents' => $adherents,
            'carnets' => $carnets,
            'periodicites' => $periodicites,
            'stats' => $this->stats
        ]);
    }
}
