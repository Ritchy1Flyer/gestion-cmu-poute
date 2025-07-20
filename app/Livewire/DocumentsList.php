<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Document;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DocumentsList extends Component
{
    use WithPagination;

    // Propriétés pour les filtres et la recherche
    public $globalSearch = '';
    public $typeDocumentFilter = '';
    public $statusFilter = '';
    public $structureTypeFilter = '';
    public $dateEmissionFrom = '';
    public $dateEmissionTo = '';
    public $montantMin = '';
    public $montantMax = '';
    public $createdByFilter = '';
    public $showFilters = false;
    public $showSuggestions = false;
    public $suggestions = [];

    // Propriétés pour l'interface

    public $selectedDocument = null;

    // Propriétés pour les statistiques
    public $showStats = true;
    public $statsData = [];

    protected $paginationTheme = 'bootstrap';

    // Listeners pour les événements
    protected $listeners = ['refreshStats' => 'loadStats'];

    // Méthodes pour les filtres et la recherche
    public function updatingGlobalSearch()
    {
        $this->resetPage();
        $this->loadSuggestions();
    }

    public function updatingTypeDocumentFilter()
    {
        $this->resetPage();
    }

    public function updatingDateEmissionFrom()
    {
        $this->resetPage();
    }

    public function updatingDateEmissionTo()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingStructureTypeFilter()
    {
        $this->resetPage();
    }

    public function updatingMontantMin()
    {
        $this->resetPage();
    }

    public function updatingMontantMax()
    {
        $this->resetPage();
    }

    public function updatingCreatedByFilter()
    {
        $this->resetPage();
    }

    // Méthodes pour les suggestions de recherche
    public function loadSuggestions()
    {
        if (strlen($this->globalSearch) >= 2) {
            $this->suggestions = Document::with(['user', 'structureSanitaire'])
                ->where('code_beneficiaire', 'like', '%' . $this->globalSearch . '%')
                ->orWhereHas('user', function ($q) {
                    $q->where('nom', 'like', '%' . $this->globalSearch . '%')
                        ->orWhere('prenom', 'like', '%' . $this->globalSearch . '%')
                        ->orWhere('email', 'like', '%' . $this->globalSearch . '%');
                })
                ->orWhereHas('structureSanitaire', function ($q) {
                    $q->where('nomStructure', 'like', '%' . $this->globalSearch . '%');
                })
                ->limit(5)
                ->get()
                ->map(function ($doc) {
                    return [
                        'id' => $doc->id,
                        'name' => ($doc->user->nom ?? '') . ' ' . ($doc->user->prenom ?? ''),
                        'email' => $doc->user->email ?? '',
                        'telephone' => $doc->user->telephone ?? '',
                        'code' => $doc->code_beneficiaire,
                        'structure' => $doc->structureSanitaire->nomStructure ?? ''
                    ];
                })
                ->toArray();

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
        $this->suggestions = [];
        $this->resetPage();
    }

    // Méthodes pour les actions rapides
    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function toggleStats()
    {
        $this->showStats = !$this->showStats;
        if ($this->showStats) {
            $this->loadStats();
        }
    }

    public function clearSearch()
    {
        $this->globalSearch = '';
        $this->showSuggestions = false;
        $this->suggestions = [];
        $this->resetPage();
    }

    public function resetAllFilters()
    {
        $this->globalSearch = '';
        $this->typeDocumentFilter = '';
        $this->statusFilter = '';
        $this->structureTypeFilter = '';
        $this->dateEmissionFrom = '';
        $this->dateEmissionTo = '';
        $this->montantMin = '';
        $this->montantMax = '';
        $this->createdByFilter = '';
        $this->showSuggestions = false;
        $this->suggestions = [];
        $this->resetPage();
        $this->loadStats();
    }

    // Filtres rapides par période
    public function filterToday()
    {
        $this->dateEmissionFrom = now()->format('Y-m-d');
        $this->dateEmissionTo = now()->format('Y-m-d');
        $this->resetPage();
    }

    public function filterThisWeek()
    {
        $this->dateEmissionFrom = now()->startOfWeek()->format('Y-m-d');
        $this->dateEmissionTo = now()->endOfWeek()->format('Y-m-d');
        $this->resetPage();
    }

    public function filterThisMonth()
    {
        $this->dateEmissionFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateEmissionTo = now()->endOfMonth()->format('Y-m-d');
        $this->resetPage();
    }

    public function filterLastMonth()
    {
        $this->dateEmissionFrom = now()->subMonth()->startOfMonth()->format('Y-m-d');
        $this->dateEmissionTo = now()->subMonth()->endOfMonth()->format('Y-m-d');
        $this->resetPage();
    }

    // Propriétés calculées
    public function getHasActiveFiltersProperty()
    {
        return !empty($this->globalSearch) ||
            !empty($this->typeDocumentFilter) ||
            !empty($this->statusFilter) ||
            !empty($this->structureTypeFilter) ||
            !empty($this->dateEmissionFrom) ||
            !empty($this->dateEmissionTo) ||
            !empty($this->montantMin) ||
            !empty($this->montantMax) ||
            !empty($this->createdByFilter);
    }

    public function getActiveFiltersCountProperty()
    {
        $count = 0;
        if (!empty($this->globalSearch)) $count++;
        if (!empty($this->typeDocumentFilter)) $count++;
        if (!empty($this->statusFilter)) $count++;
        if (!empty($this->structureTypeFilter)) $count++;
        if (!empty($this->dateEmissionFrom) || !empty($this->dateEmissionTo)) $count++;
        if (!empty($this->montantMin) || !empty($this->montantMax)) $count++;
        if (!empty($this->createdByFilter)) $count++;
        return $count;
    }

    public function getUsersProperty()
    {
        return User::select('id', 'nom', 'prenom')
            ->whereHas('documents')
            ->orderBy('nom')
            ->get();
    }

    // Méthodes pour les statistiques
    public function loadStats()
    {
        $this->statsData = [
            'total_documents' => Document::count(),
            'documents_actifs' => Document::where(function ($q) {
                $q->whereNull('date_expiration')
                    ->orWhere('date_expiration', '>=', now());
            })->count(),
            'documents_expires' => Document::where('date_expiration', '<', now())->count(),
            'documents_ce_mois' => Document::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'documents_mois_dernier' => Document::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count(),
            'types_repartition' => Document::select('typeDocument', DB::raw('count(*) as total'))
                ->groupBy('typeDocument')
                ->get()
                ->pluck('total', 'typeDocument')
                ->toArray(),
            'structures_repartition' => Document::join('structures_sanitaires', 'documents.structure_sanitaire_id', '=', 'structures_sanitaires.id')
                ->select('structures_sanitaires.typeStructure', DB::raw('count(*) as total'))
                ->groupBy('structures_sanitaires.typeStructure')
                ->get()
                ->pluck('total', 'typeStructure')
                ->toArray(),
            'evolution_mensuelle' => $this->getEvolutionMensuelle(),
            'montant_total_estimé' => $this->getMontantTotalEstime(),
        ];
    }

    private function getEvolutionMensuelle()
    {
        return Document::select(
            DB::raw('MONTH(created_at) as mois'),
            DB::raw('YEAR(created_at) as annee'),
            DB::raw('count(*) as total')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('annee', 'mois')
            ->orderBy('annee', 'asc')
            ->orderBy('mois', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'mois' => Carbon::create($item->annee, $item->mois)->format('M Y'),
                    'total' => $item->total
                ];
            })
            ->toArray();
    }

    private function getMontantTotalEstime()
    {
        $total = 0;

        // Calcul basé sur les attestations
        $total += Document::join('attestation_soins', 'documents.id', '=', 'attestation_soins.document_id')
            ->sum('attestation_soins.montants');

        // Calcul basé sur les bons de pharmacie
        $total += Document::join('bon_de_pharmacies', 'documents.id', '=', 'bon_de_pharmacies.document_id')
            ->sum('bon_de_pharmacies.montant');

        // Calcul basé sur les lettres de garantie
        $total += Document::join('lettre_de_garanties', 'documents.id', '=', 'lettre_de_garanties.document_id')
            ->sum('lettre_de_garanties.montants');

        return $total;
    }

    // Méthodes pour les actions sur les documents



    public function editDocument($documentId)
    {
        return redirect()->route('gerant.prestation.edit', $documentId);
    }

    public function downloadPdf($documentId)
    {
        return redirect()->route('gerant.prestation.pdf', $documentId);
    }

    public function duplicateDocument($documentId)
    {
        $document = Document::with(['lettre_garantie', 'bonPharmacies', 'attestations'])->find($documentId);

        if ($document) {
            $newDocument = $document->replicate();
            $newDocument->created_at = now();
            $newDocument->save();

            // Dupliquer les relations
            foreach ($document->lettre_garantie as $lettre) {
                $newLettre = $lettre->replicate();
                $newLettre->document_id = $newDocument->id;
                $newLettre->save();
            }

            foreach ($document->bonPharmacies as $bon) {
                $newBon = $bon->replicate();
                $newBon->document_id = $newDocument->id;
                $newBon->save();
            }

            foreach ($document->attestations as $attestation) {
                $newAttestation = $attestation->replicate();
                $newAttestation->document_id = $newDocument->id;
                $newAttestation->save();
            }

            session()->flash('success', 'Document dupliqué avec succès!');
            $this->loadStats();
        }
    }

    public function confirmDelete($documentId)
    {
        $document = Document::find($documentId);

        if ($document) {
            // Supprimer les relations
            $document->lettre_garantie()->delete();
            $document->bonPharmacies()->delete();
            $document->attestations()->delete();
            $document->delete();

            session()->flash('success', 'Document supprimé avec succès!');
            $this->loadStats();
        }
    }

    // Méthodes d'export


    public function mount()
    {

        $this->selectedDocument = null;
        $this->showFilters = false;
        $this->loadStats();
    }

    public function render()
    {
        $query = Document::with(['user', 'structureSanitaire', 'lettre_garantie', 'bonPharmacies', 'attestations']);

        // Application des filtres
        if ($this->globalSearch) {
            $query->where(function ($q) {
                $q->where('code_beneficiaire', 'like', '%' . $this->globalSearch . '%')
                    ->orWhereHas('user', function ($subQ) {
                        $subQ->where('nom', 'like', '%' . $this->globalSearch . '%')
                            ->orWhere('prenom', 'like', '%' . $this->globalSearch . '%')
                            ->orWhere('email', 'like', '%' . $this->globalSearch . '%');
                    })
                    ->orWhereHas('structureSanitaire', function ($subQ) {
                        $subQ->where('nomStructure', 'like', '%' . $this->globalSearch . '%');
                    });
            });
        }

        if ($this->typeDocumentFilter) {
            $query->where('typeDocument', $this->typeDocumentFilter);
        }

        if ($this->structureTypeFilter) {
            $query->whereHas('structureSanitaire', function ($q) {
                $q->where('typeStructure', $this->structureTypeFilter);
            });
        }

        if ($this->dateEmissionFrom) {
            $query->whereDate('date_emission', '>=', $this->dateEmissionFrom);
        }

        if ($this->dateEmissionTo) {
            $query->whereDate('date_emission', '<=', $this->dateEmissionTo);
        }

        if ($this->createdByFilter) {
            $query->where('user_id', $this->createdByFilter);
        }

        if ($this->statusFilter) {
            switch ($this->statusFilter) {
                case 'active':
                    $query->where(function ($q) {
                        $q->whereNull('date_expiration')
                            ->orWhere('date_expiration', '>=', now());
                    });
                    break;
                case 'expired':
                    $query->where('date_expiration', '<', now());
                    break;
                case 'pending':
                    $query->whereNull('date_emission');
                    break;
                case 'cancelled':
                    $query->where('status', 'cancelled');
                    break;
            }
        }

        // Filtres de montant (approximatif basé sur les relations)
        if ($this->montantMin || $this->montantMax) {
            $query->where(function ($q) {
                if ($this->montantMin) {
                    $q->whereHas('attestations', function ($subQ) {
                        $subQ->where('montants', '>=', $this->montantMin);
                    })
                        ->orWhereHas('bonPharmacies', function ($subQ) {
                            $subQ->where('montant', '>=', $this->montantMin);
                        })
                        ->orWhereHas('lettre_garantie', function ($subQ) {
                            $subQ->where('montants', '>=', $this->montantMin);
                        });
                }

                if ($this->montantMax) {
                    $q->whereHas('attestations', function ($subQ) {
                        $subQ->where('montants', '<=', $this->montantMax);
                    })
                        ->orWhereHas('bonPharmacies', function ($subQ) {
                            $subQ->where('montant', '<=', $this->montantMax);
                        })
                        ->orWhereHas('lettre_garantie', function ($subQ) {
                            $subQ->where('montants', '<=', $this->montantMax);
                        });
                }
            });
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.documents-list', compact('documents'));
    }
}
