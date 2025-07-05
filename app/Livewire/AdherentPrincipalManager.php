<?php

namespace App\Livewire;

use App\Enums\CarnetType;
use App\Enums\Profil;
use App\Models\AdherentPrincipal;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class AdherentPrincipalManager extends Component
{
    use WithPagination;

    // Propriétés de filtrage
    public $globalSearch = '';
    public $statusFilter = '';
    public $carnetTypeFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $ageMin = '';
    public $ageMax = '';
    public $perPage = 10;
    public $sortColumn = 'date_entree';
    public $sortDirection = 'desc';

    // Propriétés pour l'interface
    public $showSuggestions = false;
    public $suggestions = [];
    public $selectedIds = [];
    public $selectAll = false;

    protected $queryString = [
        'globalSearch' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'carnetTypeFilter' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
        'ageMin' => ['except' => ''],
        'ageMax' => ['except' => ''],
        'perPage' => ['except' => 10],
        'sortColumn' => ['except' => 'date_entree'],
        'sortDirection' => ['except' => 'desc'],
        'page' => ['except' => 1],
    ];

    protected $listeners = [
        'resetFilters' => 'resetAllFilters',
        'saveFilters' => 'saveCurrentFilters',
        'refreshData' => '$refresh'
    ];

    public function mount()
    {
        $this->loadSavedFilters();
    }

    // Méthodes de filtrage (identiques à la version précédente)
    public function updatedGlobalSearch()
    {
        $this->resetPage();
        $this->loadSearchSuggestions();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function updatedCarnetTypeFilter()
    {
        $this->resetPage();
    }

    public function updatedDateFrom()
    {
        $this->resetPage();
    }

    public function updatedDateTo()
    {
        $this->resetPage();
    }

    public function updatedAgeMin()
    {
        $this->resetPage();
    }

    public function updatedAgeMax()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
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

    public function loadSearchSuggestions()
    {
        if (strlen($this->globalSearch) >= 2) {
            $this->suggestions = AdherentPrincipal::with(['user'])
                ->whereHas('user', function (Builder $q) {
                    $q->where('nom', 'LIKE', "%{$this->globalSearch}%")
                        ->orWhere('prenom', 'LIKE', "%{$this->globalSearch}%")
                        ->orWhere('email', 'LIKE', "%{$this->globalSearch}%");
                })
                ->orWhere('telephone', 'LIKE', "%{$this->globalSearch}%")
                ->limit(5)
                ->get()
                ->map(function ($adherent) {
                    return [
                        'id' => $adherent->id,
                        'name' => $adherent->user->nom . ' ' . $adherent->user->prenom,
                        'email' => $adherent->user->email,
                        'telephone' => $adherent->telephone
                    ];
                })->toArray();

            $this->showSuggestions = count($this->suggestions) > 0;
        } else {
            $this->suggestions = [];
            $this->showSuggestions = false;
        }
    }

    public function selectSuggestion($suggestion)
    {
        $this->globalSearch = $suggestion['name'];
        $this->showSuggestions = false;
        $this->resetPage();
    }

    public function clearSearch()
    {
        $this->globalSearch = '';
        $this->suggestions = [];
        $this->showSuggestions = false;
        $this->resetPage();
    }

    public function resetAllFilters()
    {
        $this->reset([
            'globalSearch',
            'statusFilter',
            'carnetTypeFilter',
            'dateFrom',
            'dateTo',
            'ageMin',
            'ageMax',
            'sortColumn',
            'sortDirection',
            'selectedIds'
        ]);

        $this->perPage = 10;
        $this->sortColumn = 'date_entree';
        $this->sortDirection = 'desc';
        $this->selectAll = false;
        $this->resetPage();

        session()->forget('adherent_filters');

        $this->dispatch('filters-reset');
    }

    public function saveCurrentFilters()
    {
        $filters = [
            'globalSearch' => $this->globalSearch,
            'statusFilter' => $this->statusFilter,
            'carnetTypeFilter' => $this->carnetTypeFilter,
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
            'ageMin' => $this->ageMin,
            'ageMax' => $this->ageMax,
            'perPage' => $this->perPage,
            'sortColumn' => $this->sortColumn,
            'sortDirection' => $this->sortDirection,
        ];

        session(['adherent_filters' => $filters]);

        $this->dispatch('filters-saved', message: 'Filtres sauvegardés avec succès!');
    }

    public function loadSavedFilters()
    {
        $savedFilters = session('adherent_filters', []);

        foreach ($savedFilters as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    // Gestion de la sélection
    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedIds = $this->getFilteredAdherents()->pluck('id')->toArray();
        } else {
            $this->selectedIds = [];
        }
    }

    public function updatedSelectedIds()
    {
        $totalItems = $this->getFilteredAdherents()->count();
        $this->selectAll = count($this->selectedIds) === $totalItems;
    }

    // Actions en lot
    public function bulkAction($action)
    {
        if (empty($this->selectedIds)) {
            $this->dispatch('show-alert', [
                'type' => 'warning',
                'message' => 'Veuillez sélectionner au moins un adhérent.'
            ]);
            return;
        }

        switch ($action) {
            case 'activate':
                $this->bulkActivate();
                break;
            case 'deactivate':
                $this->bulkDeactivate();
                break;
            case 'delete':
                $this->bulkDelete();
                break;
        }
    }

    private function bulkActivate()
    {
        $count = \App\Models\User::whereIn('id', function ($query) {
            $query->select('user_id')
                ->from('adherent_principals')
                ->whereIn('id', $this->selectedIds);
        })->update(['email_verified_at' => now()]);

        $this->selectedIds = [];
        $this->selectAll = false;

        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => "{$count} adhérent(s) activé(s) avec succès."
        ]);
    }

    private function bulkDeactivate()
    {
        $count = \App\Models\User::whereIn('id', function ($query) {
            $query->select('user_id')
                ->from('adherent_principals')
                ->whereIn('id', $this->selectedIds);
        })->update(['email_verified_at' => null]);

        $this->selectedIds = [];
        $this->selectAll = false;

        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => "{$count} adhérent(s) désactivé(s) avec succès."
        ]);
    }

    private function bulkDelete()
    {
        $adherents = AdherentPrincipal::whereIn('id', $this->selectedIds)->get();
        $count = 0;

        foreach ($adherents as $adherent) {
            $adherent->user->delete();
            $adherent->delete();
            $count++;
        }

        $this->selectedIds = [];
        $this->selectAll = false;

        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => "{$count} adhérent(s) supprimé(s) avec succès."
        ]);
    }

    public function getFilteredAdherents()
    {
        $query = AdherentPrincipal::with(['user', 'carnet']);

        // Recherche globale
        if (!empty($this->globalSearch)) {
            $search = $this->globalSearch;
            $query->whereHas('user', function (Builder $q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                    ->orWhere('prenom', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })->orWhere('telephone', 'LIKE', "%{$search}%")
                ->orWhere('numCni', 'LIKE', "%{$search}%");
        }

        // Filtre par statut
        if (!empty($this->statusFilter)) {
            switch ($this->statusFilter) {
                case 'active':
                    $query->whereHas('user', function (Builder $q) {
                        $q->whereNotNull('email_verified_at');
                    });
                    break;
                case 'inactive':
                    $query->whereHas('user', function (Builder $q) {
                        $q->whereNull('email_verified_at');
                    });
                    break;
                case 'pending':
                    $query->where('created_at', '>', now()->subDays(7))
                        ->whereHas('user', function (Builder $q) {
                            $q->whereNull('email_verified_at');
                        });
                    break;
                case 'suspended':
                    $query->whereHas('user', function (Builder $q) {
                        $q->whereNotNull('suspended_at');
                    });
                    break;
            }
        }

        // Filtre par type de carnet
        if (!empty($this->carnetTypeFilter)) {
            $query->whereHas('carnet', function (Builder $q) {
                $q->where('type_carnet', $this->carnetTypeFilter);
            });
        }

        // Filtre par période
        if (!empty($this->dateFrom)) {
            $query->whereDate('date_entree', '>=', $this->dateFrom);
        }
        if (!empty($this->dateTo)) {
            $query->whereDate('date_entree', '<=', $this->dateTo);
        }

        // Filtre par âge
        if (!empty($this->ageMin)) {
            $maxBirthDate = now()->subYears($this->ageMin);
            $query->whereDate('date_naissance', '<=', $maxBirthDate);
        }
        if (!empty($this->ageMax)) {
            $minBirthDate = now()->subYears($this->ageMax);
            $query->whereDate('date_naissance', '>=', $minBirthDate);
        }

        // Tri
        if (in_array($this->sortColumn, ['nom', 'prenom', 'email'])) {
            $query->join('users', 'adherent_principals.user_id', '=', 'users.id')
                ->orderBy("users.{$this->sortColumn}", $this->sortDirection)
                ->select('adherent_principals.*');
        } else {
            $query->orderBy($this->sortColumn, $this->sortDirection);
        }

        return $query->paginate($this->perPage);
    }

    public function getStatistics()
    {
        $total = AdherentPrincipal::count();
        $active = AdherentPrincipal::whereHas('user', function (Builder $q) {
            $q->whereNotNull('email_verified_at');
        })->count();

        $thisMonth = AdherentPrincipal::whereMonth('date_entree', now()->month)
            ->whereYear('date_entree', now()->year)
            ->count();

        $pending = AdherentPrincipal::where('created_at', '>', now()->subDays(7))
            ->whereHas('user', function (Builder $q) {
                $q->whereNull('email_verified_at');
            })->count();

        return [
            'total' => $total,
            'active' => $active,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
            'this_month' => $thisMonth,
            'pending' => $pending,
            'growth' => $this->calculateGrowthRate()
        ];
    }

    private function calculateGrowthRate()
    {
        $currentMonth = AdherentPrincipal::whereMonth('date_entree', now()->month)
            ->whereYear('date_entree', now()->year)
            ->count();

        $lastMonth = AdherentPrincipal::whereMonth('date_entree', now()->subMonth()->month)
            ->whereYear('date_entree', now()->subMonth()->year)
            ->count();

        if ($lastMonth == 0) return $currentMonth > 0 ? 100 : 0;

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1);
    }

    public function render()
    {
        $adherents = $this->getFilteredAdherents();
        $stats = $this->getStatistics();
        $typeCarnet = CarnetType::cases();

        return view('livewire.adherent-principal-manager', [
            'adherents' => $adherents,
            'stats' => $stats,
            'typeCarnet' => $typeCarnet
        ]);
    }
}
