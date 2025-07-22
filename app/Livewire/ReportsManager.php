<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Adherent;
use App\Models\Beneficiaire;
use App\Models\Document;
use App\Models\AttestationSoins;
use App\Models\BonDePharmacie;
use App\Models\LettreDeGarantie;
use App\Models\Cotisation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsManager extends Component
{
    public $dateDebut;
    public $dateFin;
    public $typeRapport = 'general';
    public $periodePredefinie = '';

    // Statistiques
    public $totalAdherents = 0;
    public $totalBeneficiaires = 0;
    public $totalPrestations = 0;
    public $montantTotalPrestations = 0;
    public $evolutionAdherents = [];
    public $evolutionBeneficiaires = [];
    public $prestationsParType = [];
    public $cotisationsStats = [];
    public $topStructures = [];

    public function mount()
    {
        $this->dateDebut = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateFin = Carbon::now()->endOfMonth()->format('Y-m-d');
        $this->loadData();
    }

    public function updatedPeriodePredefinie()
    {
        switch ($this->periodePredefinie) {
            case 'aujourd_hui':
                $this->dateDebut = Carbon::today()->format('Y-m-d');
                $this->dateFin = Carbon::today()->format('Y-m-d');
                break;
            case 'cette_semaine':
                $this->dateDebut = Carbon::now()->startOfWeek()->format('Y-m-d');
                $this->dateFin = Carbon::now()->endOfWeek()->format('Y-m-d');
                break;
            case 'ce_mois':
                $this->dateDebut = Carbon::now()->startOfMonth()->format('Y-m-d');
                $this->dateFin = Carbon::now()->endOfMonth()->format('Y-m-d');
                break;
            case 'ce_trimestre':
                $this->dateDebut = Carbon::now()->startOfQuarter()->format('Y-m-d');
                $this->dateFin = Carbon::now()->endOfQuarter()->format('Y-m-d');
                break;
            case 'cette_annee':
                $this->dateDebut = Carbon::now()->startOfYear()->format('Y-m-d');
                $this->dateFin = Carbon::now()->endOfYear()->format('Y-m-d');
                break;
        }
        $this->loadData();
    }

    public function updatedDateDebut()
    {
        $this->loadData();
    }

    public function updatedDateFin()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->loadStatistiquesGenerales();
        $this->loadEvolutionAdherents();
        $this->loadEvolutionBeneficiaires();
        $this->loadPrestationsParType();
        $this->loadCotisationsStats();
        $this->loadTopStructures();
    }

    private function loadStatistiquesGenerales()
    {
        $dateDebut = Carbon::parse($this->dateDebut)->startOfDay();
        $dateFin = Carbon::parse($this->dateFin)->endOfDay();

        // Total adhérents
        $this->totalAdherents = Adherent::whereBetween('date_entree', [$dateDebut, $dateFin])->count();

        // Total bénéficiaires
        $this->totalBeneficiaires = Beneficiaire::whereBetween('date_entree', [$dateDebut, $dateFin])->count();

        // Total prestations
        $attestations = AttestationSoins::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->count();

        $bons = BonDePharmacie::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->count();

        $lettres = LettreDeGarantie::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->count();

        $this->totalPrestations = $attestations + $bons + $lettres;

        // Montant total prestations
        $montantAttestations = AttestationSoins::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->sum('montant');

        $montantBons = BonDePharmacie::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->sum('montant');

        $montantLettres = LettreDeGarantie::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->sum('montant');

        $this->montantTotalPrestations = $montantAttestations + $montantBons + $montantLettres;
    }

    private function loadEvolutionAdherents()
    {
        $dateDebut = Carbon::parse($this->dateDebut);
        $dateFin = Carbon::parse($this->dateFin);

        $this->evolutionAdherents = Adherent::selectRaw('DATE(date_entree) as date, COUNT(*) as count')
            ->whereBetween('date_entree', [$dateDebut, $dateFin])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('d/m/Y'),
                    'count' => $item->count
                ];
            })
            ->toArray();
    }

    private function loadEvolutionBeneficiaires()
    {
        $dateDebut = Carbon::parse($this->dateDebut);
        $dateFin = Carbon::parse($this->dateFin);

        $this->evolutionBeneficiaires = Beneficiaire::selectRaw('DATE(date_entree) as date, COUNT(*) as count')
            ->whereBetween('date_entree', [$dateDebut, $dateFin])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('d/m/Y'),
                    'count' => $item->count
                ];
            })
            ->toArray();
    }

    private function loadPrestationsParType()
    {
        $dateDebut = Carbon::parse($this->dateDebut);
        $dateFin = Carbon::parse($this->dateFin);

        $attestations = AttestationSoins::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->count();

        $bons = BonDePharmacie::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->count();

        $lettres = LettreDeGarantie::whereHas('document', function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_emission', [$dateDebut, $dateFin]);
        })->count();

        // S'assurer qu'il y a au moins des données pour éviter un graphique vide
        if ($attestations == 0 && $bons == 0 && $lettres == 0) {
            $this->prestationsParType = [
                ['type' => 'Aucune prestation', 'count' => 1, 'color' => '#e9ecef']
            ];
        } else {
            $this->prestationsParType = [];

            if ($attestations > 0) {
                $this->prestationsParType[] = [
                    'type' => 'Attestations de soins',
                    'count' => $attestations,
                    'color' => '#206bc4'
                ];
            }

            if ($bons > 0) {
                $this->prestationsParType[] = [
                    'type' => 'Bons de pharmacie',
                    'count' => $bons,
                    'color' => '#79a6dc'
                ];
            }

            if ($lettres > 0) {
                $this->prestationsParType[] = [
                    'type' => 'Lettres de garantie',
                    'count' => $lettres,
                    'color' => '#fab005'
                ];
            }
        }
    }

    private function loadCotisationsStats()
    {
        $dateDebut = Carbon::parse($this->dateDebut);
        $dateFin = Carbon::parse($this->dateFin);

        $totalCotisations = Cotisation::whereBetween('date_paiement', [$dateDebut, $dateFin])->sum('montant');
        $nombreCotisations = Cotisation::whereBetween('date_paiement', [$dateDebut, $dateFin])->count();
        $cotisationsExpirees = Cotisation::expirees()->count();
        $cotisationsValides = Cotisation::valides()->count();

        $this->cotisationsStats = [
            'total_montant' => $totalCotisations,
            'nombre_cotisations' => $nombreCotisations,
            'cotisations_expirees' => $cotisationsExpirees,
            'cotisations_valides' => $cotisationsValides
        ];
    }

    private function loadTopStructures()
    {
        $dateDebut = Carbon::parse($this->dateDebut);
        $dateFin = Carbon::parse($this->dateFin);

        $this->topStructures = DB::table('documents')
            ->join('structures_sanitaires', 'documents.structure_sanitaire_id', '=', 'structures_sanitaires.id')
            ->whereBetween('documents.date_emission', [$dateDebut, $dateFin])
            ->select(
                'structures_sanitaires.nomStructure',
                'structures_sanitaires.typeStructure',
                DB::raw('COUNT(*) as nombre_documents')
            )
            ->groupBy('structures_sanitaires.id', 'structures_sanitaires.nomStructure', 'structures_sanitaires.typeStructure')
            ->orderBy('nombre_documents', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    public function exportPDF()
    {
        // Logique d'export PDF
        session()->flash('success', 'Export PDF en cours de développement');
    }

    public function exportExcel()
    {
        // Logique d'export Excel
        session()->flash('success', 'Export Excel en cours de développement');
    }

    public function render()
    {
        return view('livewire.reports-manager');
    }
}
