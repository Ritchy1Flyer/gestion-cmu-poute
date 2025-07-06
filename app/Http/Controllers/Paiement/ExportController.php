<?php

namespace App\Http\Controllers\Cotisations;

use App\Http\Controllers\Controller;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ExportController extends Controller
{
    public function __construct(
        private ExportService $exportService
    ) {}

    /**
     * Export Excel des cotisations
     */
    public function excel(Request $request)
    {
        try {
            // Récupération des paramètres depuis la query string
            $adherentIds = $request->input('adherent_ids', []);
            $filters = $request->input('filters', []);

            // Conversion des chaînes en tableaux si nécessaire
            if (is_string($adherentIds)) {
                $adherentIds = explode(',', $adherentIds);
            }

            Log::info('Export Excel demandé', [
                'adherent_ids' => $adherentIds,
                'filters' => $filters,
                'user' => auth()->id() ?? 'guest'
            ]);

            return $this->exportService->downloadCotisationsExcel($adherentIds, $filters);
        } catch (\Exception $e) {
            Log::error('Erreur export Excel', [
                'error' => $e->getMessage(),
                'user' => auth()->id() ?? 'guest'
            ]);

            return response()->json([
                'error' => 'Erreur lors de l\'export Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export PDF des cotisations
     */
    public function pdf(Request $request)
    {
        try {
            $adherentIds = $request->input('adherent_ids', []);
            $filters = $request->input('filters', []);

            if (is_string($adherentIds)) {
                $adherentIds = explode(',', $adherentIds);
            }

            Log::info('Export PDF demandé', [
                'adherent_ids' => $adherentIds,
                'filters' => $filters,
                'user' => auth()->id() ?? 'guest'
            ]);

            return $this->exportService->downloadCotisationsPdf($adherentIds, $filters);
        } catch (\Exception $e) {
            Log::error('Erreur export PDF', [
                'error' => $e->getMessage(),
                'user' => auth()->id() ?? 'guest'
            ]);

            return response()->json([
                'error' => 'Erreur lors de l\'export PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export CSV des cotisations
     */
    public function csv(Request $request)
    {
        try {
            $adherentIds = $request->input('adherent_ids', []);
            $filters = $request->input('filters', []);

            if (is_string($adherentIds)) {
                $adherentIds = explode(',', $adherentIds);
            }

            Log::info('Export CSV demandé', [
                'adherent_ids' => $adherentIds,
                'filters' => $filters,
                'user' => auth()->id() ?? 'guest'
            ]);

            return $this->exportService->downloadCotisationsCsv($adherentIds, $filters);
        } catch (\Exception $e) {
            Log::error('Erreur export CSV', [
                'error' => $e->getMessage(),
                'user' => auth()->id() ?? 'guest'
            ]);

            return response()->json([
                'error' => 'Erreur lors de l\'export CSV: ' . $e->getMessage()
            ], 500);
        }
    }
}
