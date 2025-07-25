<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Adherent;
use App\Models\Beneficiaire;
use App\Models\AttestationSoins;
use App\Models\BonDePharmacie;
use App\Models\LettreDeGarantie;
use App\Models\Cotisation;
use App\Exports\ReportsExport;
use App\Imports\AdherentsImport;
use App\Imports\BeneficiairesImport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsManager extends Component
{
    use WithFileUploads;

    public $dateDebut;
    public $dateFin;
    public $typeRapport = 'general';
    public $periodePredefinie = '';

    // Upload files
    public $importFile;
    public $importType = 'adherents';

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
        try {
            $data = [
                'totalAdherents' => $this->totalAdherents,
                'totalBeneficiaires' => $this->totalBeneficiaires,
                'totalPrestations' => $this->totalPrestations,
                'montantTotalPrestations' => $this->montantTotalPrestations,
                'evolutionAdherents' => $this->evolutionAdherents,
                'evolutionBeneficiaires' => $this->evolutionBeneficiaires,
                'prestationsParType' => $this->prestationsParType,
                'cotisationsStats' => $this->cotisationsStats,
                'topStructures' => $this->topStructures,
            ];

            $pdf = Pdf::loadView('gerant.rapport.rapport-mutuelle', [
                'data' => $data,
                'dateDebut' => $this->dateDebut,
                'dateFin' => $this->dateFin
            ]);

            $filename = 'rapport-mutuelle-' . $this->dateDebut . '-' . $this->dateFin . '.pdf';

            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, $filename);
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }


    public function exportExcel()
    {
        try {
            $data = [
                'totalAdherents' => $this->totalAdherents,
                'totalBeneficiaires' => $this->totalBeneficiaires,
                'totalPrestations' => $this->totalPrestations,
                'montantTotalPrestations' => $this->montantTotalPrestations,
                'evolutionAdherents' => $this->evolutionAdherents,
                'evolutionBeneficiaires' => $this->evolutionBeneficiaires,
                'prestationsParType' => $this->prestationsParType,
                'cotisationsStats' => $this->cotisationsStats,
                'topStructures' => $this->topStructures,
            ];

            $filename = 'rapport-mutuelle-' . $this->dateDebut . '-' . $this->dateFin . '.xlsx';

            // Utiliser l'export simple pour éviter les erreurs de compatibilité
            return Excel::download(new \App\Exports\SimpleReportsExport($data, $this->dateDebut, $this->dateFin), $filename);
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la génération du fichier Excel: ' . $e->getMessage());
            \Log::error('Export Excel Error: ' . $e->getMessage());
        }
    }

    public function importData()
    {
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
            'importType' => 'required|in:adherents,beneficiaires'
        ]);

        try {
            DB::beginTransaction();

            if ($this->importType === 'adherents') {
                Excel::import(new AdherentsImport, $this->importFile->path());
                $message = 'Adhérents importés avec succès!';
            } else {
                Excel::import(new BeneficiairesImport, $this->importFile->path());
                $message = 'Bénéficiaires importés avec succès!';
            }

            DB::commit();

            // Recharger les données
            $this->loadData();

            session()->flash('success', $message);
            $this->importFile = null;
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Erreur lors de l\'importation: ' . $e->getMessage());
        }
    }

    public function downloadTemplate($type)
    {
        if ($type === 'adherents') {
            $headers = [
                ['nom', 'prenom', 'email', 'date_naissance', 'date_entree', 'num_cni', 'lieu_naissance', 'telephone', 'adresse'],
                ['Doe', 'John', 'john.doe@example.com', '1990-01-01', '2024-01-01', '123456789', 'Dakar', '771234567', '123 Rue Example']
            ];
            $filename = 'template-adherents.xlsx';
        } else {
            $headers = [
                ['nom', 'prenom', 'email', 'date_naissance', 'date_entree', 'numero_carnet', 'code_beneficiaire', 'lieu_naissance', 'telephone', 'adresse'],
                ['Doe', 'Jane', 'jane.doe@example.com', '1995-01-01', '2024-01-01', 'CARNET001', 'BEN001', 'Dakar', '771234568', '456 Rue Example']
            ];
            $filename = 'template-beneficiaires.xlsx';
        }

        return Excel::download(new class($headers) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data;
            }
        }, $filename);
    }

    public function render()
    {
        return view('livewire.reports-manager');
    }
}
