<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Document;
use App\Models\User;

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
    public $showModal = false;
    public $selectedDocument = null;

    // Propriétés pour la compatibilité
    public $search = '';
    public $typeFilter = '';
    public $dateFrom = '';
    public $dateTo = '';

    protected $paginationTheme = 'bootstrap';

    // Méthodes pour les filtres et la recherche
    public function updatingGlobalSearch()
    {
        $this->resetPage();
        $this->search = $this->globalSearch;
    }

    public function updatingTypeDocumentFilter()
    {
        $this->resetPage();
        $this->typeFilter = $this->typeDocumentFilter;
    }

    public function updatingDateEmissionFrom()
    {
        $this->resetPage();
        $this->dateFrom = $this->dateEmissionFrom;
    }

    public function updatingDateEmissionTo()
    {
        $this->resetPage();
        $this->dateTo = $this->dateEmissionTo;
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

    // Méthodes pour les actions rapides
    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function clearSearch()
    {
        $this->globalSearch = '';
        $this->search = '';
        $this->showSuggestions = false;
        $this->suggestions = [];
        $this->resetPage();
    }

    public function clearDateFilters()
    {
        $this->dateEmissionFrom = '';
        $this->dateEmissionTo = '';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->resetPage();
    }

    public function clearMontantFilters()
    {
        $this->montantMin = '';
        $this->montantMax = '';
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
        $this->search = '';
        $this->typeFilter = '';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->showSuggestions = false;
        $this->suggestions = [];
        $this->resetPage();
    }

    public function filterToday()
    {
        $this->dateEmissionFrom = now()->format('Y-m-d');
        $this->dateEmissionTo = now()->format('Y-m-d');
        $this->dateFrom = $this->dateEmissionFrom;
        $this->dateTo = $this->dateEmissionTo;
        $this->resetPage();
    }

    public function filterThisWeek()
    {
        $this->dateEmissionFrom = now()->startOfWeek()->format('Y-m-d');
        $this->dateEmissionTo = now()->endOfWeek()->format('Y-m-d');
        $this->dateFrom = $this->dateEmissionFrom;
        $this->dateTo = $this->dateEmissionTo;
        $this->resetPage();
    }

    public function filterThisMonth()
    {
        $this->dateEmissionFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateEmissionTo = now()->endOfMonth()->format('Y-m-d');
        $this->dateFrom = $this->dateEmissionFrom;
        $this->dateTo = $this->dateEmissionTo;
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
            !empty($this->createdByFilter) ||
            !empty($this->search) ||
            !empty($this->typeFilter) ||
            !empty($this->dateFrom) ||
            !empty($this->dateTo);
    }

    public function getActiveFiltersCountProperty()
    {
        $count = 0;
        if (!empty($this->globalSearch) || !empty($this->search)) $count++;
        if (!empty($this->typeDocumentFilter) || !empty($this->typeFilter)) $count++;
        if (!empty($this->statusFilter)) $count++;
        if (!empty($this->structureTypeFilter)) $count++;
        if (!empty($this->dateEmissionFrom) || !empty($this->dateEmissionTo) || !empty($this->dateFrom) || !empty($this->dateTo)) $count++;
        if (!empty($this->montantMin) || !empty($this->montantMax)) $count++;
        if (!empty($this->createdByFilter)) $count++;
        return $count;
    }

    public function getUsersProperty()
    {
        return User::select('id', 'nom', 'prenom')->get();
    }

    // Méthodes pour les suggestions
    public function selectSuggestion($suggestion)
    {
        $this->globalSearch = $suggestion['name'];
        $this->search = $this->globalSearch;
        $this->showSuggestions = false;
        $this->suggestions = [];
        $this->resetPage();
    }

    // Méthodes pour les actions sur les documents
    public function viewDocument($documentId)
    {
        $this->selectedDocument = Document::with(['user', 'structureSanitaire', 'lettre_garantie', 'bonPharmacies', 'attestations'])->find($documentId);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedDocument = null;
    }

    public function editDocument($documentId)
    {
        return redirect()->route('gerant.prestation.edit', $documentId);
    }

    public function downloadPdf($documentId)
    {
        session()->flash('success', 'Téléchargement du PDF en cours...');
    }

    public function sendEmail($documentId)
    {
        session()->flash('success', 'Email envoyé avec succès!');
    }

    public function duplicateDocument($documentId)
    {
        $document = Document::with(['lettre_garantie', 'bonPharmacies', 'attestations'])->find($documentId);
        if ($document) {
            $newDocument = $document->replicate();
            $newDocument->created_at = now();
            $newDocument->save();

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
        }
    }

    public function confirmDelete($documentId)
    {
        $document = Document::find($documentId);
        if ($document) {
            $document->lettre_garantie()->delete();
            $document->bonPharmacies()->delete();
            $document->attestations()->delete();
            $document->delete();
            session()->flash('success', 'Document supprimé avec succès!');
        }
    }

    // Méthodes d'export
    public function exportExcel()
    {
        session()->flash('success', 'Export Excel en cours...');
    }

    public function exportPdf()
    {
        session()->flash('success', 'Export PDF en cours...');
    }

    public function exportCsv()
    {
        session()->flash('success', 'Export CSV en cours...');
    }

    public function mount()
    {
        $this->showModal = false;
        $this->selectedDocument = null;
        $this->showFilters = false;
    }

    public function render()
    {
        $documents = Document::with(['user', 'structureSanitaire', 'lettre_garantie', 'bonPharmacies', 'attestations'])
            ->when($this->globalSearch, function ($query) {
                $query->where('code_beneficiaire', 'like', '%' . $this->globalSearch . '%')
                    ->orWhereHas('user', function ($q) {
                        $q->where('nom', 'like', '%' . $this->globalSearch . '%')
                            ->orWhere('prenom', 'like', '%' . $this->globalSearch . '%');
                    })
                    ->orWhereHas('structureSanitaire', function ($q) {
                        $q->where('nomStructure', 'like', '%' . $this->globalSearch . '%');
                    });
            })
            ->when($this->typeDocumentFilter, function ($query) {
                $query->where('typeDocument', $this->typeDocumentFilter);
            })
            ->when($this->structureTypeFilter, function ($query) {
                $query->whereHas('structureSanitaire', function ($q) {
                    $q->where('typeStructure', $this->structureTypeFilter);
                });
            })
            ->when($this->dateEmissionFrom, function ($query) {
                $query->whereDate('date_emission', '>=', $this->dateEmissionFrom);
            })
            ->when($this->dateEmissionTo, function ($query) {
                $query->whereDate('date_emission', '<=', $this->dateEmissionTo);
            })
            ->when($this->createdByFilter, function ($query) {
                $query->where('user_id', $this->createdByFilter);
            })
            ->when($this->statusFilter, function ($query) {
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
                        // Logique pour les documents en attente
                        break;
                    case 'cancelled':
                        // Logique pour les documents annulés
                        break;
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.documents-list', compact('documents'));
    }
}
