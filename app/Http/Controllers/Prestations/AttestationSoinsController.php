<?php

namespace App\Http\Controllers\Prestations;

use App\Enums\Prestations\NaturePrestation;
use App\Enums\Prestations\NiveauPrestations;
use App\Enums\Prestations\TypeDocument;
use App\Enums\Prestations\TypePriseEnCharge;
use App\Enums\Prestations\TypeStructureSanitaire;
use App\Helpers\PartsAttestation;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\AttestationSoins;
use App\Models\Document;
use App\Models\StructuresSanitaire;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use App\Events\AttestationDeleted;
use App\Events\AttestationUpdated;

class AttestationSoinsController extends Controller
{

    /**
     * Imprimer une attestation de soins
     */
    public function print($id)
    {
        $document = Document::with([
            'adherent.user',
            'attestations',
            'structureSanitaire'
        ])->findOrFail($id);

        // Vérifier que le document a des attestations
        if ($document->attestations->isEmpty()) {
            return redirect()->back()->with('error', 'Aucune attestation trouvée pour ce document.');
        }

        return view('gerant.adherents.prestations.attestation.print', compact('document'));
    }

    /**
     * Générer le PDF de l'attestation
     */
    public function generatePdf($id)
    {
        $document = Document::with([
            'adherent.user',
            'attestations',
            'structureSanitaire'
        ])->findOrFail($id);

        if ($document->attestations->isEmpty()) {
            return redirect()->back()->with('error', 'Aucune attestation trouvée pour ce document.');
        }

        // Si vous utilisez DomPDF ou similaire
        // $pdf = PDF::loadView('gerant.adherents.prestations.attestation.pdf', compact('document'));
        // return $pdf->download('attestation-' . $document->code_beneficiaire . '.pdf');

        // Pour l'instant, rediriger vers la vue d'impression
        return $this->print($id);
    }

    /**
     * Imprimer plusieurs attestations
     */
    public function printMultiple(Request $request)
    {
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'exists:documents,id'
        ]);

        $documents = Document::with([
            'adherent.user',
            'attestations',
            'structureSanitaire'
        ])->whereIn('id', $validated['document_ids'])->get();

        return view('gerant.adherents.prestations.attestation.print-multiple', compact('documents'));
    }

    /**
     * Aperçu avant impression
     */
    public function preview($id)
    {
        $document = Document::with([
            'adherent.user',
            'attestations',
            'structureSanitaire'
        ])->findOrFail($id);

        if ($document->attestations->isEmpty()) {
            return redirect()->back()->with('error', 'Aucune attestation trouvée pour ce document.');
        }

        return view('gerant.adherents.prestations.attestation.preview', compact('document'));
    }

    public function index(Request $request)
    {
        $typeStructures = TypeStructureSanitaire::cases();
        $typePrisecharge = TypePriseEnCharge::cases();
        $naturePrestations = NaturePrestation::cases();
        // Ajouter cette ligne manquante
        $typeDocuments = TypeDocument::cases();
        $adherents = Adherent::with(['user'])->get();

        // Récupération des documents avec recherche et tri
        $documents = $this->getFilteredDocuments($request);

        // Statistiques
        $stats = $this->getStatistics();

        return view('gerant.adherents.prestations.attestation.index', compact(
            'naturePrestations',
            'adherents',
            'typePrisecharge',
            'typeStructures',
            'typeDocuments', // Ajouter ici
            'documents',
            'stats'
        ));
    }

    private function getFilteredDocuments(Request $request)
    {
        $query = Document::with(['adherent.user', 'attestations', 'structureSanitaire'])
            ->select('documents.*');

        // Recherche générale - corriger selon la structure réelle
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('adherent.user', function (Builder $subQ) use ($search) {
                    $subQ->where('nom', 'LIKE', "%{$search}%")
                        ->orWhere('prenom', 'LIKE', "%{$search}%");
                })
                    ->orWhere('code_beneficiaire', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par type de document - corriger le nom de colonne
        if ($request->filled('typeDocument')) {
            $query->where('typeDocument', $request->get('typeDocument'));
        }

        // Filtre par nature de prestation
        if ($request->filled('naturePrestation')) {
            $query->whereHas('attestations', function (Builder $q) use ($request) {
                $q->where('naturePrestation', $request->get('naturePrestation'));
            });
        }

        // Filtre par type de structure
        if ($request->filled('typeStructure')) {
            $query->whereHas('structureSanitaire', function (Builder $q) use ($request) {
                $q->where('typeStructure', $request->get('typeStructure'));
            });
        }

        // Filtre par date - corriger les noms de colonnes
        if ($request->filled('date_debut')) {
            $query->whereDate('date_emission', '>=', $request->get('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_emission', '<=', $request->get('date_fin'));
        }

        // Filtre par statut (actif/expiré)
        if ($request->filled('statut')) {
            if ($request->get('statut') === 'actif') {
                $query->where('date_expiration', '>', now());
            } elseif ($request->get('statut') === 'expire') {
                $query->where('date_expiration', '<=', now());
            }
        }

        // Tri
        $sortBy = $request->get('sort_by', 'date_emission');
        $sortDirection = $request->get('sort_direction', 'desc');

        $query = $this->applySorting($query, $sortBy, $sortDirection);

        // Pagination
        $perPage = $request->get('per_page', 10);
        return $query->paginate($perPage)->appends($request->query());
    }

    private function applySorting(Builder $query, string $sortBy, string $sortDirection)
    {
        $validDirections = ['asc', 'desc'];
        $direction = in_array($sortDirection, $validDirections) ? $sortDirection : 'desc';

        switch ($sortBy) {
            case 'nom':
                $query->join('adherents', 'documents.code_beneficiaire', '=', 'adherents.code_beneficiaire')
                    ->join('users', 'adherents.user_id', '=', 'users.id')
                    ->orderBy('users.nom', $direction)
                    ->select('documents.*'); // Important pour éviter les conflits
                break;

            case 'prenom':
                $query->join('adherents', 'documents.code_beneficiaire', '=', 'adherents.code_beneficiaire')
                    ->join('users', 'adherents.user_id', '=', 'users.id')
                    ->orderBy('users.prenom', $direction)
                    ->select('documents.*');
                break;

            case 'code_beneficiaire':
                $query->orderBy('code_beneficiaire', $direction);
                break;

            case 'date_emission':
                $query->orderBy('date_emission', $direction);
                break;

            case 'date_expiration':
                $query->orderBy('date_expiration', $direction);
                break;

            case 'typeDocument':
                $query->orderBy('typeDocument', $direction);
                break;

            case 'attestations_count':
                $query->withCount('attestations')
                    ->orderBy('attestations_count', $direction);
                break;

            default:
                $query->orderBy('date_emission', 'desc');
        }

        return $query;
    }

    public function search(Request $request)
    {
        $term = $request->get('term');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $documents = Document::with(['adherent.user', 'attestations'])
            ->where(function ($query) use ($term) {
                $query->whereHas('adherent.user', function (Builder $q) use ($term) {
                    $q->where('nom', 'LIKE', "%{$term}%")
                        ->orWhere('prenom', 'LIKE', "%{$term}%");
                })
                    ->orWhere('code_beneficiaire', 'LIKE', "%{$term}%");
            })
            ->limit(10)
            ->get()
            ->map(function ($document) {
                return [
                    'id' => $document->id,
                    'label' => ($document->adherent->user->nom ?? '') . ' ' . ($document->adherent->user->prenom ?? ''),
                    'code' => $document->code_beneficiaire,
                    'attestations_count' => $document->attestations->count()
                ];
            });

        return response()->json($documents);
    }

    public function filter(Request $request)
    {
        try {
            $documents = $this->getFilteredDocuments($request);

            $data = $documents->items();

            // Transformer les données pour l'affichage
            $transformedData = collect($data)->map(function ($document) {
                return [
                    'id' => $document->id,
                    'adherent' => [
                        'user' => [
                            'nom' => $document->adherent->user->nom ?? 'N/A',
                            'prenom' => $document->adherent->user->prenom ?? ''
                        ]
                    ],
                    'code_beneficiaire' => $document->code_beneficiaire,
                    'typeDocument' => $document->typeDocument,
                    'date_emission' => $document->date_emission,
                    'date_expiration' => $document->date_expiration,
                    'attestations' => $document->attestations->map(function ($att) {
                        return [
                            'naturePrestation' => $att->naturePrestation,
                            'partMs' => $att->partMs,
                            'partBeneficiaire' => $att->partBeneficiaire
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $transformedData,
                'pagination' => [
                    'current_page' => $documents->currentPage(),
                    'last_page' => $documents->lastPage(),
                    'per_page' => $documents->perPage(),
                    'total' => $documents->total(),
                    'from' => $documents->firstItem(),
                    'to' => $documents->lastItem()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du filtrage: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Statistiques pour le dashboard
     */
    private function getStatistics()
    {
        return [
            'total_documents' => Document::count(),
            'documents_actifs' => Document::where('date_expiration', '>', now())->count(),
            'documents_expires' => Document::where('date_expiration', '<=', now())->count(),
            'total_attestations' => AttestationSoins::count(),
            'documents_ce_mois' => Document::whereMonth('date_emission', now()->month)
                ->whereYear('date_emission', now()->year)
                ->count(),
            'par_nature_prestation' => $this->getStatsByNaturePrestation(),
            'par_type_structure' => $this->getStatsByTypeStructure(),
            'evolution_mensuelle' => $this->getMonthlyEvolution()
        ];
    }

    /**
     * Statistiques par nature de prestation
     */
    private function getStatsByNaturePrestation()
    {
        return AttestationSoins::select('naturePrestation')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('naturePrestation')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->naturePrestation => $item->count];
            });
    }

    /**
     * Statistiques par type de structure
     */
    private function getStatsByTypeStructure()
    {
        return Document::join('structures_sanitaires', 'documents.structure_sanitaire_id', '=', 'structures_sanitaires.id')
            ->select('structures_sanitaires.typeStructure')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('structures_sanitaires.typeStructure')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->typeStructure => $item->count];
            });
    }

    /**
     * Évolution mensuelle des documents
     */
    private function getMonthlyEvolution()
    {
        return Document::selectRaw('YEAR(date_emission) as year, MONTH(date_emission) as month, COUNT(*) as count')
            ->where('date_emission', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::createFromDate($item->year, $item->month, 1)->format('Y-m'),
                    'count' => $item->count
                ];
            });
    }

    /**
     * Export des données
     */
    public function export(Request $request)
    {
        $documents = $this->getFilteredDocuments($request);

        $filename = 'attestations_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($documents) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($file, [
                'Nom',
                'Prénom',
                'Code Bénéficiaire',
                'Type Document',
                'Nature Prestation',
                'Date Émission',
                'Date Expiration',
                'Statut',
                'Nombre Attestations'
            ]);

            // Données
            foreach ($documents as $document) {
                fputcsv($file, [
                    $document->adherent->user->nom ?? 'N/A',
                    $document->adherent->user->prenom ?? '',
                    $document->code_beneficiaire,
                    $document->typeDocument ?? 'Attestation',
                    $document->attestations->first()->naturePrestation ?? 'N/A',
                    $document->date_emission,
                    $document->date_expiration,
                    $document->date_expiration > now() ? 'Actif' : 'Expiré',
                    $document->attestations->count()
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Recherche par code bénéficiaire
     */
    public function searchByCode(Request $request)
    {
        $code = $request->get('code');

        $documents = Document::with(['adherent.user', 'attestations'])
            ->where('code_beneficiaire', 'LIKE', "%{$code}%")
            ->limit(5)
            ->get();

        return response()->json($documents);
    }

    /**
     * Recherche par période
     */
    public function searchByPeriod(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $documents = Document::with(['adherent.user', 'attestations'])
            ->whereBetween('date_emission', [$validated['date_debut'], $validated['date_fin']])
            ->orderBy('date_emission', 'desc')
            ->get();

        return response()->json([
            'documents' => $documents,
            'count' => $documents->count(),
            'period' => [
                'debut' => $validated['date_debut'],
                'fin' => $validated['date_fin']
            ]
        ]);
    }

    /**
     * Recherche par adhérent
     */
    public function searchByAdherent(Request $request)
    {
        $adherentId = $request->get('adherent_id');

        $documents = Document::with(['adherent.user', 'attestations'])
            ->where('user_id', $adherentId)
            ->orderBy('date_emission', 'desc')
            ->get();

        return response()->json($documents);
    }

    /**
     * Tri personnalisé
     */
    public function customSort(Request $request)
    {
        $validated = $request->validate([
            'sort_by' => 'required|in:nom,prenom,code_beneficiaire,date_emission,date_expiration,attestations_count',
            'sort_direction' => 'required|in:asc,desc'
        ]);

        $query = Document::with(['adherent.user', 'attestations']);
        $query = $this->applySorting($query, $validated['sort_by'], $validated['sort_direction']);

        $documents = $query->paginate(10);

        return response()->json($documents);
    }

    /**
     * Fonction de création (existante)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'naturePrestation' => 'required|in:' . implode(',', array_column(NaturePrestation::cases(), 'value')),
            'typeStructure' => 'required|in:' . implode(',', array_column(TypeStructureSanitaire::cases(), 'value')),
            'nomStructure' => 'required|string',
            'adresse' => 'required|string'
        ]);

        $adherent = Adherent::where('user_id', $validated['user_id'])->first();

        if (!$adherent) {
            return back()->withErrors(['user_id' => 'Aucun adhérent trouvé pour cet utilisateur.']);
        }

        $structure = StructuresSanitaire::create([
            'typeStructure' => $validated['typeStructure'],
            'nomStructure' => $validated['nomStructure'],
            'adresse' => $validated['adresse'],
            'date_soins' => now(),
        ]);

        $document = Document::create([
            'carnet_id' => $adherent->carnet_id,
            'user_id' => $adherent->user_id,
            'code_beneficiaire' => $adherent->code_beneficiaire,
            'structure_sanitaire_id' => $structure->id,
            'niveauPrestation' => NiveauPrestations::PAQUET_DE_BASE->value,
            'typePriseEnCharge' => TypePriseEnCharge::PARTIELLE->value,
            'date_emission' => now(),
            'date_expiration' => now()->addHours(24),
        ]);

        AttestationSoins::create([
            'document_id' => $document->id,
            'naturePrestation' => $validated['naturePrestation'],
            'partMs' => PartsAttestation::MS,
            'partBeneficiaire' => PartsAttestation::BENEFICIAIRE,
        ]);

        // Déclencher l'événement
        $attestation = AttestationSoins::where('document_id', $document->id)->first();


        return redirect()->back()->with('success', 'Attestation de Soins enregistrée avec succès.');
    }

    /**
     * Affichage des détails d'un document
     */
    public function show($id)
    {
        $document = Document::with(['adherent.user', 'attestations', 'structureSanitaire'])
            ->findOrFail($id);

        return response()->json($document);
    }

    /**
     * Suppression d'un document
     */
    public function destroy($id)
    {
        $document = Document::findOrFail($id);

        // Avant la suppression
        $adherentName = $document->adherent->user->nom . ' ' . $document->adherent->user->prenom;
        $documentId = $document->id;

        // Supprimer les attestations associées
        $document->attestations()->delete();

        // Supprimer le document
        $document->delete();

        // Après la suppression


        return response()->json(['message' => 'Document supprimé avec succès']);
    }

    /**
     * Mise à jour du statut d'un document
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'date_expiration' => 'required|date'
        ]);

        $document = Document::findOrFail($id);
        $document->update(['date_expiration' => $validated['date_expiration']]);



        return response()->json(['message' => 'Statut mis à jour avec succès']);
    }
}
