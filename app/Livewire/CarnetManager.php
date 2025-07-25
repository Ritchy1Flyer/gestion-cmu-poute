<?php

namespace App\Livewire;

use App\Models\Beneficiaire;
use App\Models\Carnet;
use App\Models\Adherent;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Enums\CarnetType; // Ajout de l'import pour l'Enum CarnetType

class CarnetManager extends Component
{
    use WithPagination;

    // Propriétés de filtrage
    public $quickSearch = '';
    public $filterStatus = ''; // Cette propriété acceptera maintenant 'actif', 'inactif', 'inconnu'
    public $filterBeneficiaires = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $perPage = 10;
    public $sortColumn = 'created_at';
    public $sortDirection = 'desc';

    // Propriétés pour l'interface
    public $showFilters = false;
    public $selectedIds = [];
    public $selectAll = false;
    public $suggestions = [];
    public $showSuggestions = false;
    public $page = 1;

    protected $queryString = [
        'quickSearch' => ['except' => ''],
        'filterStatus' => ['except' => ''],
        'filterBeneficiaires' => ['except' => ''],
        'filterDateFrom' => ['except' => ''],
        'filterDateTo' => ['except' => ''],
        'perPage' => ['except' => 12],
        'sortColumn' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'page' => ['except' => 1],
    ];

    protected $listeners = [
        'resetFilters' => 'resetAllFilters',
        'refreshData' => '$refresh',
        'toggleFilters' => 'toggleFiltersPanel'
    ];

    public function mount()
    {
        $this->loadSavedFilters();
    }

    // Méthodes de mise à jour des filtres
    // public function updatedQuickSearch()
    // {
    //     $this->resetPage();
    //     $this->loadSearchSuggestions();
    // }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedFilterBeneficiaires()
    {
        $this->resetPage();
    }

    public function updatedFilterDateFrom()
    {
        $this->resetPage();
    }

    public function updatedFilterDateTo()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    // Gestion des suggestions de recherche
    // public function loadSearchSuggestions()
    // {
    //     if (strlen($this->quickSearch) >= 2) {
    //         $this->suggestions = Carnet::with('adherent.user')
    //             ->whereHas('adherent.user', function (Builder $q) {
    //                 $q->where('nom', 'LIKE', "%{$this->quickSearch}%")
    //                     ->orWhere('prenom', 'LIKE', "%{$this->quickSearch}%");
    //             })
    //             ->orWhere('numero_carnet', 'LIKE', "%{$this->quickSearch}%")
    //             ->limit(5)
    //             ->get()
    //             ->map(function ($carnet) {
    //                 return [
    //                     'id' => $carnet->id,
    //                     'text' => $carnet->adherent->user->nom . ' ' . $carnet->adherent->user->prenom,
    //                     'numero' => $carnet->numero_carnet,
    //                     'type' => 'carnet'
    //                 ];
    //             })
    //             ->toArray();
    //         $this->showSuggestions = count($this->suggestions) > 0;
    //     } else {
    //         $this->suggestions = [];
    //         $this->showSuggestions = false;
    //     }
    // }

    public function selectSuggestion($suggestion)
    {
        $this->quickSearch = $suggestion['text'];
        $this->showSuggestions = false;
        $this->resetPage();
    }

    public function clearSearch()
    {
        $this->quickSearch = '';
        $this->suggestions = [];
        $this->showSuggestions = false;
        $this->resetPage();
    }

    // Gestion des filtres
    public function toggleFiltersPanel()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function resetAllFilters()
    {
        $this->reset([
            'quickSearch',
            'filterStatus',
            'filterBeneficiaires',
            'filterDateFrom',
            'filterDateTo',
            'selectedIds'
        ]);
        $this->perPage = 12;
        $this->sortColumn = 'created_at';
        $this->sortDirection = 'desc';
        $this->selectAll = false;
        $this->showFilters = true;
        $this->resetPage();
        session()->forget('carnet_filters');
        $this->dispatch('filters-reset');
    }

    public function saveCurrentFilters()
    {
        $filters = [
            'quickSearch' => $this->quickSearch,
            'filterStatus' => $this->filterStatus,
            'filterBeneficiaires' => $this->filterBeneficiaires,
            'filterDateFrom' => $this->filterDateFrom,
            'filterDateTo' => $this->filterDateTo,
            'perPage' => $this->perPage,
            'sortColumn' => $this->sortColumn,
            'sortDirection' => $this->sortDirection,
        ];
        session(['carnet_filters' => $filters]);
        $this->dispatch('filters-saved', message: 'Filtres sauvegardés avec succès!');
    }

    public function loadSavedFilters()
    {
        $savedFilters = session('carnet_filters', []);
        foreach ($savedFilters as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    // Tri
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

    // Gestion de la sélection
    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedIds = $this->getFilteredCarnets()->pluck('id')->toArray();
        } else {
            $this->selectedIds = [];
        }
    }

    public function updatedSelectedIds()
    {
        $totalItems = $this->getFilteredCarnets()->count();
        $this->selectAll = count($this->selectedIds) === $totalItems;
    }

    // Actions en lot
    public function bulkAction($action)
    {
        if (empty($this->selectedIds)) {
            $this->dispatch('show-alert', ['type' => 'warning', 'message' => 'Veuillez sélectionner au moins un carnet.']);
            return;
        }

        switch ($action) {
            case 'extend':
                $this->bulkExtend();
                break;
            case 'delete':
                $this->bulkDelete();
                break;
            case 'export':
                $this->bulkExport();
                break;
        }
    }

    // prolonger la carnet de 12 mois Perspective
    private function bulkExtend($months = 12)
    {
        try {
            DB::beginTransaction();
            Carnet::whereIn('id', $this->selectedIds)->update([
                'date_expiration' => DB::raw("DATE_ADD(date_expiration, INTERVAL {$months} MONTH)")
            ]);
            DB::commit();
            $this->selectedIds = [];
            $this->selectAll = false;
            $this->dispatch('show-alert', ['type' => 'success', 'message' => count($this->selectedIds) . " carnet(s) prolongé(s) de {$months} mois."]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-alert', ['type' => 'error', 'message' => 'Erreur lors de la prolongation des carnets.']);
        }
    }

    private function bulkDelete()
    {
        try {
            DB::beginTransaction();
            // Vérifier que les carnets peuvent être supprimés
            $carnetsWithBeneficiaires = Carnet::whereIn('id', $this->selectedIds)
                ->withCount('beneficiaires')
                ->having('beneficiaires_count', '>', 0)
                ->count();

            if ($carnetsWithBeneficiaires > 0) {
                $this->dispatch('show-alert', ['type' => 'error', 'message' => 'Certains carnets contiennent des bénéficiaires et ne peuvent pas être supprimés.']);
                return;
            }

            Carnet::whereIn('id', $this->selectedIds)->delete();
            DB::commit();
            $count = count($this->selectedIds);
            $this->selectedIds = [];
            $this->selectAll = false;
            $this->dispatch('show-alert', ['type' => 'success', 'message' => "{$count} carnet(s) supprimé(s) avec succès."]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-alert', ['type' => 'error', 'message' => 'Erreur lors de la suppression des carnets.']);
        }
    }

    private function bulkExport()
    {
        // Logique d'export des carnets sélectionnés
        $this->dispatch('show-alert', ['type' => 'info', 'message' => 'Export en cours...']);
    }

    // Requête principale optimisée
    public function getFilteredCarnets()
    {
        $query = Carnet::with(['adherent.user'])->withCount('beneficiaires');

        // Recherche globale
        if (!empty($this->quickSearch)) {
            $search = $this->quickSearch;
            $query->where(function (Builder $q) use ($search) {
                $q->whereHas('adherent.user', function (Builder $subQ) use ($search) {
                    $subQ->where('nom', 'LIKE', "%{$search}%")
                        ->orWhere('prenom', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                })->orWhere('numero_carnet', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par statut (basé sur l'accesseur du modèle Carnet)
        if (!empty($this->filterStatus)) {
            $statusToFilter = $this->filterStatus; // 'actif', 'inactif', 'inconnu'

            $query->where(function (Builder $q) use ($statusToFilter) {
                if ($statusToFilter === 'actif') {
                    $q->where(function (Builder $subQ) {
                        // Carnet Familial actif: >= 3 bénéficiaires
                        $subQ->where('type_carnet', CarnetType::FAMILIAL)
                            ->whereHas('beneficiaires', function (Builder $bQ) {
                                $bQ->select(DB::raw('count(*)'))
                                    ->havingRaw('count(*) >= 3');
                            });
                    })->orWhere(function (Builder $subQ) {
                        // Carnet Élève actif: >= 1 bénéficiaire
                        $subQ->where('type_carnet', CarnetType::FAMILIAL)
                            ->whereHas('beneficiaires', function (Builder $bQ) {
                                $bQ->select(DB::raw('count(*)'))
                                    ->havingRaw('count(*) >= 3');
                            });
                    });
                } elseif ($statusToFilter === 'inactif') {
                    $q->where(function (Builder $subQ) {
                        // Carnet Familial inactif: < 3 bénéficiaires
                        $subQ->where('type_carnet', CarnetType::FAMILIAL)
                            ->whereDoesntHave('beneficiaires', function (Builder $bQ) {
                                $bQ->select(DB::raw('count(*)'))
                                    ->havingRaw('count(*) >= 3');
                            });
                    })->orWhere(function (Builder $subQ) {
                        // Carnet Élève inactif: < 1 bénéficiaire (0 bénéficiaires)
                        $subQ->where('type_carnet', CarnetType::FAMILIAL)
                            ->whereDoesntHave('beneficiaires', function (Builder $bQ) {
                                $bQ->select(DB::raw('count(*)'))
                                    ->havingRaw('count(*) >= 3');
                            });
                    });
                } elseif ($statusToFilter === 'inconnu') {
                    // Carnets dont le type n'est pas géré par la logique 'actif'/'inactif'
                    $q->whereNotIn('type_carnet', [CarnetType::FAMILIAL, CarnetType::FAMILIAL]);
                }
            });
        }

        // Filtre par nombre de bénéficiaires
        if (!empty($this->filterBeneficiaires)) {
            switch ($this->filterBeneficiaires) {
                case '1-2':
                    $query->having('beneficiaires_count', '<=', 2);
                    break;
                case '3-5':
                    $query->havingBetween('beneficiaires_count', [3, 5]);
                    break;
                case '6+':
                    $query->having('beneficiaires_count', '>=', 6);
                    break;
            }
        }

        // Filtre par date de création
        if (!empty($this->filterDateFrom)) {
            $query->where('date_creation', '>=', $this->filterDateFrom);
        }

        // Filtre par date d'expiration
        if (!empty($this->filterDateTo)) {
            $query->where('date_expiration', '<=', $this->filterDateTo);
        }

        // Tri
        $query->orderBy($this->sortColumn, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    // Statistiques du dashboard (non modifiées, elles utilisent toujours les dates d'expiration)
    public function getStatistics()
    {
        return [
            'total_carnets' => Carnet::count(),
            'carnets_actifs' => Carnet::where('date_expiration', '>', now())->count(),
            'carnets_expires' => Carnet::where('date_expiration', '<=', now())->count(),
            'carnets_expire_bientot' => Carnet::whereBetween('date_expiration', [now(), now()->addDays(30)])->count(),
            'total_beneficiaires' => Beneficiaire::count(),
            'nouveaux_ce_mois' => Carnet::whereMonth('created_at', now()->month)->count(),
        ];
    }

    public function render()
    {
        $carnets = $this->getFilteredCarnets();
        $stats = $this->getStatistics();

        return view('livewire.carnet-manager', [
            'carnets' => $carnets,
            'stats' => $stats
        ]);
    }
}
