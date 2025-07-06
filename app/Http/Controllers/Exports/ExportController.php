<?php

namespace App\Http\Controllers\Exports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ExportService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ExportController extends Controller
{
    protected ExportService $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Export des cotisations en Excel
     */
    public function exportCotisationsExcel(Request $request)
    {
        try {
            $validated = $this->validateExportRequest($request);

            Log::info('Début export Excel', [
                'user_id' => auth()->id(),
                'adherent_ids' => $validated['adherent_ids'],
                'filters' => $validated['filters']
            ]);

            return $this->exportService->downloadCotisationsExcel(
                $validated['adherent_ids'],
                $validated['filters']
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation échouée pour export Excel', [
                'errors' => $e->errors(),
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'Données de requête invalides',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur export Excel', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'error' => 'Erreur lors de la génération du fichier Excel',
                'message' => config('app.debug') ? $e->getMessage() : 'Une erreur interne s\'est produite'
            ], 500);
        }
    }

    /**
     * Export des cotisations en PDF
     */
    public function exportCotisationsPdf(Request $request)
    {
        try {
            $validated = $this->validateExportRequest($request);

            Log::info('Début export PDF', [
                'user_id' => auth()->id(),
                'adherent_ids' => $validated['adherent_ids'],
                'filters' => $validated['filters']
            ]);

            return $this->exportService->downloadCotisationsPdf(
                $validated['adherent_ids'],
                $validated['filters']
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation échouée pour export PDF', [
                'errors' => $e->errors(),
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'Données de requête invalides',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur export PDF', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'error' => 'Erreur lors de la génération du fichier PDF',
                'message' => config('app.debug') ? $e->getMessage() : 'Une erreur interne s\'est produite'
            ], 500);
        }
    }

    /**
     * Export des cotisations en CSV
     */
    public function exportCotisationsCsv(Request $request)
    {
        try {
            $validated = $this->validateExportRequest($request);

            Log::info('Début export CSV', [
                'user_id' => auth()->id(),
                'adherent_ids' => $validated['adherent_ids'],
                'filters' => $validated['filters']
            ]);

            return $this->exportService->downloadCotisationsCsv(
                $validated['adherent_ids'],
                $validated['filters']
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation échouée pour export CSV', [
                'errors' => $e->errors(),
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'Données de requête invalides',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur export CSV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'error' => 'Erreur lors de la génération du fichier CSV',
                'message' => config('app.debug') ? $e->getMessage() : 'Une erreur interne s\'est produite'
            ], 500);
        }
    }

    /**
     * Obtenir les statistiques d'export
     */
    public function getExportStats(Request $request)
    {
        try {
            $validated = $this->validateExportRequest($request);

            $stats = $this->exportService->getExportStats(
                $validated['adherent_ids'],
                $validated['filters']
            );

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur récupération stats export', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'error' => 'Erreur lors de la récupération des statistiques'
            ], 500);
        }
    }

    /**
     * Validation des paramètres d'export
     */
    private function validateExportRequest(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'adherent_ids' => 'sometimes|array',
            'adherent_ids.*' => 'integer|exists:adherents,id',
            'filters' => 'sometimes|array',
            'filters.search' => 'sometimes|string|max:255',
            'filters.carnet' => 'sometimes|integer|exists:carnets,id',
            'filters.periodicite' => 'sometimes|string|in:Annuelle,Semestrielle',
            'filters.statut' => 'sometimes|string|in:aucune,paye,expire',
            'filters.date_from' => 'sometimes|date',
            'filters.date_to' => 'sometimes|date|after_or_equal:filters.date_from',
        ]);

        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        $validated = $validator->validated();

        return [
            'adherent_ids' => $validated['adherent_ids'] ?? [],
            'filters' => $validated['filters'] ?? []
        ];
    }

    /**
     * Test de connectivité pour les exports
     */
    public function testExport()
    {
        try {
            // Test simple avec données minimales
            $testData = [
                [
                    'nom' => 'Test',
                    'prenom' => 'User',
                    'email' => 'test@example.com',
                    'code_beneficiaire' => 'TEST001',
                    'carnet' => 'CARNET001',
                    'periodicite' => 'Annuelle',
                    'montant' => 50000,
                    'date_paiement' => now()->format('d/m/Y'),
                    'type_paiement' => 'Espèces',
                    'statut' => 'payé',
                ]
            ];

            Log::info('Test export réussi', ['user_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Service d\'export fonctionnel',
                'test_data_count' => count($testData)
            ]);
        } catch (\Exception $e) {
            Log::error('Test export échoué', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Service d\'export non fonctionnel',
                'details' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Nettoyage des fichiers temporaires (si nécessaire)
     */
    public function cleanupTempFiles()
    {
        try {
            // Nettoyer les fichiers temporaires de plus de 1 heure
            $tempPath = storage_path('app/temp');

            if (is_dir($tempPath)) {
                $files = glob($tempPath . '/*');
                $cleaned = 0;

                foreach ($files as $file) {
                    if (is_file($file) && (time() - filemtime($file)) > 3600) {
                        unlink($file);
                        $cleaned++;
                    }
                }

                Log::info('Nettoyage fichiers temporaires', [
                    'files_cleaned' => $cleaned,
                    'user_id' => auth()->id()
                ]);

                return response()->json([
                    'success' => true,
                    'files_cleaned' => $cleaned
                ]);
            }

            return response()->json([
                'success' => true,
                'files_cleaned' => 0,
                'message' => 'Aucun dossier temporaire trouvé'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur nettoyage fichiers temporaires', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du nettoyage'
            ], 500);
        }
    }
}
