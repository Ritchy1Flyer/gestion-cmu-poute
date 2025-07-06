<?php

namespace App\Services;

use App\Exports\CotisationsExport;
use App\Models\Adherent;
use App\Models\Cotisation;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class ExportService
{
    /**
     * Export vers Excel
     */
    public function exportCotisationsToExcel(array $adherentIds = [], array $filters = []): string
    {
        try {
            $data = $this->getCotisationsData($adherentIds, $filters);

            $fileName = 'cotisations_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
            $filePath = 'exports/' . $fileName;

            // Créer le dossier s'il n'existe pas
            if (!Storage::exists('exports')) {
                Storage::makeDirectory('exports');
            }

            Excel::store(new CotisationsExport($data, 'Cotisations ' . now()->format('d/m/Y')), $filePath);

            Log::info('Export Excel généré', ['file' => $filePath, 'records' => count($data)]);

            return $filePath;
        } catch (\Exception $e) {
            Log::error('Erreur export Excel', ['error' => $e->getMessage()]);
            throw new \Exception('Erreur lors de la génération du fichier Excel: ' . $e->getMessage());
        }
    }

    /**
     * Export vers PDF
     */
    public function exportCotisationsToPdf(array $adherentIds = [], array $filters = []): string
    {
        try {
            $data = $this->getCotisationsData($adherentIds, $filters);

            $pdf = Pdf::loadView('exports.cotisations-pdf', compact('data'))
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'defaultFont' => 'DejaVu Sans',
                    'isHtml5ParserEnabled' => true,
                    'isPhpEnabled' => true,
                    'debugKeepTemp' => false,
                    'debugCss' => false,
                    'debugLayout' => false,
                    'debugLayoutLines' => false,
                    'debugLayoutBlocks' => false,
                    'debugLayoutInline' => false,
                    'debugLayoutPaddingBox' => false,
                ]);

            $fileName = 'cotisations_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            $filePath = 'exports/' . $fileName;

            // Créer le dossier s'il n'existe pas
            if (!Storage::exists('exports')) {
                Storage::makeDirectory('exports');
            }

            Storage::put($filePath, $pdf->output());

            Log::info('Export PDF généré', ['file' => $filePath, 'records' => count($data)]);

            return $filePath;
        } catch (\Exception $e) {
            Log::error('Erreur export PDF', ['error' => $e->getMessage()]);
            throw new \Exception('Erreur lors de la génération du fichier PDF: ' . $e->getMessage());
        }
    }

    /**
     * Export vers CSV
     */
    public function exportCotisationsToCsv(array $adherentIds = [], array $filters = []): string
    {
        try {
            $data = $this->getCotisationsData($adherentIds, $filters);

            $fileName = 'cotisations_' . now()->format('Y-m-d_H-i-s') . '.csv';
            $filePath = 'exports/' . $fileName;

            // Créer le dossier s'il n'existe pas
            if (!Storage::exists('exports')) {
                Storage::makeDirectory('exports');
            }

            $fullPath = storage_path('app/' . $filePath);
            $handle = fopen($fullPath, 'w');

            if (!$handle) {
                throw new \Exception('Impossible de créer le fichier CSV');
            }

            // Ajouter le BOM UTF-8 pour Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // En-têtes CSV
            fputcsv($handle, [
                'Nom',
                'Prénom',
                'Email',
                'Code Bénéficiaire',
                'Carnet',
                'Périodicité',
                'Montant',
                'Date Paiement',
                'Type Paiement',
                'Statut'
            ], ';');

            // Données
            foreach ($data as $row) {
                fputcsv($handle, [
                    $row['nom'],
                    $row['prenom'],
                    $row['email'],
                    $row['code_beneficiaire'],
                    $row['carnet'],
                    $row['periodicite'],
                    $row['montant'] !== '—' ? number_format($row['montant'], 0, ',', ' ') . ' F' : '—',
                    $row['date_paiement'],
                    $row['type_paiement'],
                    $row['statut'],
                ], ';');
            }

            fclose($handle);

            Log::info('Export CSV généré', ['file' => $filePath, 'records' => count($data)]);

            return $filePath;
        } catch (\Exception $e) {
            Log::error('Erreur export CSV', ['error' => $e->getMessage()]);
            throw new \Exception('Erreur lors de la génération du fichier CSV: ' . $e->getMessage());
        }
    }

    /**
     * Récupère les données des cotisations avec filtres
     */
    private function getCotisationsData(array $adherentIds = [], array $filters = []): array
    {
        $query = Adherent::with(['user', 'carnet', 'cotisations' => function ($q) {
            $q->orderBy('date_paiement', 'desc');
        }]);

        // Filtrer par IDs d'adhérents si spécifiés
        if (!empty($adherentIds)) {
            $query->whereIn('id', $adherentIds);
        }

        // Application des filtres
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->whereHas('user', function ($subQ) use ($filters) {
                    $subQ->where('nom', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('prenom', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('email', 'like', '%' . $filters['search'] . '%');
                })->orWhere('code_beneficiaire', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['carnet'])) {
            $query->where('carnet_id', $filters['carnet']);
        }

        if (!empty($filters['periodicite'])) {
            $query->whereHas('cotisations', function ($q) use ($filters) {
                $q->where('periodicite', $filters['periodicite']);
            });
        }

        if (!empty($filters['statut'])) {
            $this->applyStatusFilter($query, $filters['statut']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereHas('cotisations', function ($q) use ($filters) {
                $q->where('date_paiement', '>=', $filters['date_from']);
            });
        }

        if (!empty($filters['date_to'])) {
            $query->whereHas('cotisations', function ($q) use ($filters) {
                $q->where('date_paiement', '<=', $filters['date_to']);
            });
        }

        $adherents = $query->get();
        $data = [];

        foreach ($adherents as $adherent) {
            if ($adherent->cotisations->count() > 0) {
                foreach ($adherent->cotisations as $cotisation) {
                    $data[] = [
                        'nom' => $adherent->user->nom,
                        'prenom' => $adherent->user->prenom,
                        'email' => $adherent->user->email,
                        'code_beneficiaire' => $adherent->code_beneficiaire,
                        'carnet' => $adherent->carnet?->numero_carnet ?? '—',
                        'periodicite' => $cotisation->periodicite,
                        'montant' => $cotisation->montant,
                        'date_paiement' => $cotisation->date_paiement->format('d/m/Y'),
                        'type_paiement' => $cotisation->typePaiement,
                        'statut' => $this->getCotisationStatus($cotisation),
                    ];
                }
            } else {
                $data[] = [
                    'nom' => $adherent->user->nom,
                    'prenom' => $adherent->user->prenom,
                    'email' => $adherent->user->email,
                    'code_beneficiaire' => $adherent->code_beneficiaire,
                    'carnet' => $adherent->carnet?->numero_carnet ?? '—',
                    'periodicite' => '—',
                    'montant' => '—',
                    'date_paiement' => '—',
                    'type_paiement' => '—',
                    'statut' => 'Aucune cotisation',
                ];
            }
        }

        return $data;
    }

    /**
     * Applique les filtres de statut
     */
    private function applyStatusFilter($query, string $status): void
    {
        switch ($status) {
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

    /**
     * Détermine le statut d'une cotisation
     */
    private function getCotisationStatus(Cotisation $cotisation): string
    {
        $expirationDate = match (strtolower($cotisation->periodicite)) {
            'annuelle' => $cotisation->date_paiement->copy()->addYear(),
            'semestrielle' => $cotisation->date_paiement->copy()->addMonths(6),
            default => $cotisation->date_paiement->copy()->addMonths(6)
        };

        return $expirationDate->isFuture() ? 'payé' : 'expiré';
    }

    /**
     * Nettoie les anciens fichiers d'export (plus de 24h)
     */
    public function cleanOldExports(): int
    {
        $files = Storage::files('exports');
        $deletedCount = 0;

        foreach ($files as $file) {
            $lastModified = Storage::lastModified($file);
            if ($lastModified < now()->subDay()->timestamp) {
                Storage::delete($file);
                $deletedCount++;
            }
        }

        Log::info('Nettoyage des exports', ['deleted' => $deletedCount]);

        return $deletedCount;
    }
}
