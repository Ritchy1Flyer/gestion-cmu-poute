<?php

namespace App\Livewire;

use App\Models\Adherent;
use App\Models\Carnet;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BeneficiaireManager extends Component
{
    use WithPagination;

    // Propriétés de filtrage
    public $globalSearch = '';
    public $filterCarnet = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $filterAgeMin = '';
    public $filterAgeMax = '';
    public $filterLieuNaissance = '';
    public $perPage = 15;
    public $sortColumn = 'date_entree';
    public $sortDirection = 'desc';

    // Propriétés pour l'interface
    public $showFilters = false;
    public $selectedIds = [];
    public $selectAll = false;
    public $suggestions = [];
    public $showSuggestions = false;
    public $exportFormat = 'excel';

    protected $queryString = [
        'globalSearch' => ['except' => ''],
        'filterCarnet' => ['except' => ''],
        'filterDateFrom' => ['except' => ''],
        'filterDateTo' => ['except' => ''],
        'filterAgeMin' => ['except' => ''],
        'filterAgeMax' => ['except' => ''],
        'filterLieuNaissance' => ['except' => ''],
        'perPage' => ['except' => 15],
        'sortColumn' => ['except' => 'date_entree'],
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
    public function updatedGlobalSearch()
    {
        $this->resetPage();
        $this->loadSearchSuggestions();
    }

    public function updatedFilterCarnet()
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

    public function updatedFilterAgeMin()
    {
        $this->resetPage();
    }

    public function updatedFilterAgeMax()
    {
        $this->resetPage();
    }

    public function updatedFilterLieuNaissance()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    // Gestion des suggestions de recherche
    public function loadSearchSuggestions()
    {
        if (strlen($this->globalSearch) >= 2) {
            $this->suggestions = Adherent::with(['user', 'carnet'])
                ->whereHas('user', function (Builder $q) {
                    $q->where('nom', 'LIKE', "%{$this->globalSearch}%")
                        ->orWhere('prenom', 'LIKE', "%{$this->globalSearch}%")
                        ->orWhere('email', 'LIKE', "%{$this->globalSearch}%");
                })
                ->orWhere('code_beneficiaire', 'LIKE', "%{$this->globalSearch}%")
                ->limit(5)
                ->get()
                ->map(function ($adherent) {
                    return [
                        'id' => $adherent->id,
                        'name' => $adherent->user->nom . ' ' . $adherent->user->prenom,
                        'email' => $adherent->user->email,
                        'code' => $adherent->code_beneficiaire,
                        'carnet' => $adherent->carnet->numero_carnet ?? 'N/A'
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

    // Gestion des filtres
    public function toggleFiltersPanel()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function resetAllFilters()
    {
        $this->reset([
            'globalSearch',
            'filterCarnet',
            'filterDateFrom',
            'filterDateTo',
            'filterAgeMin',
            'filterAgeMax',
            'filterLieuNaissance',
            'selectedIds'
        ]);

        $this->perPage = 15;
        $this->sortColumn = 'date_entree';
        $this->sortDirection = 'desc';
        $this->selectAll = false;
        $this->showFilters = false;
        $this->resetPage();

        session()->forget('beneficiaire_filters');

        $this->dispatch('filters-reset');
    }

    public function saveCurrentFilters()
    {
        $filters = [
            'globalSearch' => $this->globalSearch,
            'filterCarnet' => $this->filterCarnet,
            'filterDateFrom' => $this->filterDateFrom,
            'filterDateTo' => $this->filterDateTo,
            'filterAgeMin' => $this->filterAgeMin,
            'filterAgeMax' => $this->filterAgeMax,
            'filterLieuNaissance' => $this->filterLieuNaissance,
            'perPage' => $this->perPage,
            'sortColumn' => $this->sortColumn,
            'sortDirection' => $this->sortDirection,
        ];

        session(['beneficiaire_filters' => $filters]);

        $this->dispatch('filters-saved', message: 'Filtres sauvegardés avec succès!');
    }

    public function loadSavedFilters()
    {
        $savedFilters = session('beneficiaire_filters', []);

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
            $this->selectedIds = $this->getFilteredBeneficiaires()->pluck('id')->toArray();
        } else {
            $this->selectedIds = [];
        }
    }

    public function updatedSelectedIds()
    {
        $totalItems = $this->getFilteredBeneficiaires()->count();
        $this->selectAll = count($this->selectedIds) === $totalItems;
    }

    // Export des données
    public function exportData($format = null)
    {
        $format = $format ?? $this->exportFormat;
        $beneficiaires = $this->getFilteredBeneficiaires()->get();

        $data = $beneficiaires->map(function ($adherent) {
            return [
                'Nom' => $adherent->user->nom,
                'Prénom' => $adherent->user->prenom,
                'Email' => $adherent->user->email,
                'Date de naissance' => $adherent->date_naissance->format('d/m/Y'),
                'Lieu de naissance' => $adherent->lieu_naissance,
                'Code bénéficiaire' => $adherent->code_beneficiaire,
                'Numéro de carnet' => $adherent->carnet->numero_carnet ?? 'N/A',
                'Date d\'inscription' => $adherent->date_entree->format('d/m/Y'),
                'Âge' => $adherent->date_naissance->age . ' ans'
            ];
        });

        switch ($format) {
            case 'excel':
                return $this->exportExcel($data);
            case 'csv':
                return $this->exportCsv($data);
            case 'pdf':
                return $this->exportPdf($data);
            default:
                $this->dispatch('show-alert', [
                    'type' => 'error',
                    'message' => 'Format d\'export non supporté.'
                ]);
        }
    }

    private function exportExcel($data)
    {
        $filename = 'beneficiaires_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        // Ici vous pouvez utiliser Laravel Excel
        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => 'Export Excel en cours de téléchargement...'
        ]);

        // Logique d'export Excel
        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // Headers
            fputcsv($handle, array_keys($data->first()));

            // Data
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function exportCsv($data)
    {
        $filename = 'beneficiaires_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // Headers
            fputcsv($handle, array_keys($data->first()));

            // Data
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function exportPdf($data)
    {
        $filename = 'beneficiaires_' . now()->format('Y-m-d_H-i-s') . '.pdf';

        // Ici vous pouvez utiliser DomPDF
        $this->dispatch('show-alert', [
            'type' => 'success',
            'message' => 'Export PDF en cours de génération...'
        ]);

        // Logique d'export PDF
    }

    public function printList()
    {
        $this->dispatch('print-list');
    }

    // Requête principale optimisée
    public function getFilteredBeneficiaires()
    {
        $query = Adherent::with(relations: ['user', 'carnet.adherentPrincipal.user']);

        // Recherche globale
        if (!empty($this->globalSearch)) {
            $search = $this->globalSearch;
            $query->where(function (Builder $q) use ($search) {
                $q->whereHas('user', function (Builder $subQ) use ($search) {
                    $subQ->where('nom', 'LIKE', "%{$search}%")
                        ->orWhere('prenom', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                })->orWhere('code_beneficiaire', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par carnet
        if (!empty($this->filterCarnet)) {
            $query->where('carnet_id', $this->filterCarnet);
        }

        // Filtre par date d'inscription
        if (!empty($this->filterDateFrom)) {
            $query->whereDate('date_entree', '>=', $this->filterDateFrom);
        }
        if (!empty($this->filterDateTo)) {
            $query->whereDate('date_entree', '<=', $this->filterDateTo);
        }

        // Filtre par âge
        if (!empty($this->filterAgeMin)) {
            $maxBirthDate = now()->subYears($this->filterAgeMin);
            $query->whereDate('date_naissance', '<=', $maxBirthDate);
        }
        if (!empty($this->filterAgeMax)) {
            $minBirthDate = now()->subYears($this->filterAgeMax);
            $query->whereDate('date_naissance', '>=', $minBirthDate);
        }

        // Filtre par lieu de naissance
        if (!empty($this->filterLieuNaissance)) {
            $query->where('lieu_naissance', 'LIKE', "%{$this->filterLieuNaissance}%");
        }

        // Tri
        if (in_array($this->sortColumn, ['nom', 'prenom', 'email'])) {
            $query->join('users', 'adherents.user_id', '=', 'users.id')
                ->orderBy("users.{$this->sortColumn}", $this->sortDirection)
                ->select('adherents.*');
        } else {
            $query->orderBy($this->sortColumn, $this->sortDirection);
        }

        return $query->paginate($this->perPage);
    }

    // Statistiques
    public function getStatistics()
    {
        $total = Adherent::count();
        $thisMonth = Adherent::whereMonth('date_entree', now()->month)
            ->whereYear('date_entree', now()->year)
            ->count();

        $lastMonth = Adherent::whereMonth('date_entree', now()->subMonth()->month)
            ->whereYear('date_entree', now()->subMonth()->year)
            ->count();

        $avgAge = Adherent::selectRaw('AVG(YEAR(CURDATE()) - YEAR(date_naissance)) as avg_age')
            ->first()->avg_age ?? 0;

        $totalCarnets = Carnet::count();

        return [
            'total' => $total,
            'this_month' => $thisMonth,
            'last_month' => $lastMonth,
            'growth' => $lastMonth > 0 ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1) : 0,
            'avg_age' => round($avgAge, 1),
            'total_carnets' => $totalCarnets,
            'avg_per_carnet' => $totalCarnets > 0 ? round($total / $totalCarnets, 1) : 0
        ];
    }

    public function getCarnets()
    {
        return Carnet::with('adherentPrincipal.user')
            ->orderBy('numero_carnet')
            ->get();
    }

    public function render()
    {
        $beneficiaires = $this->getFilteredBeneficiaires();
        $stats = $this->getStatistics();
        $carnets = $this->getCarnets();

        return view('livewire.beneficiaire-manager', [
            'beneficiaires' => $beneficiaires,
            'stats' => $stats,
            'carnets' => $carnets
        ]);
    }
}
