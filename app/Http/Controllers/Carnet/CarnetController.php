<?php

namespace App\Http\Controllers\Carnet;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\AdherentPrincipal;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CarnetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Carnet::with(['adherentPrincipal.user', 'adherents']);

        // Recherche
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('adherentPrincipal.user', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('numero_carnet', 'like', "%{$search}%");
        }

        // Filtres
        if ($request->has('status') && $request->status) {
            switch ($request->status) {
                case 'active':
                    $query->where('date_expiration', '>', now());
                    break;
                case 'expired':
                    $query->where('date_expiration', '<=', now());
                    break;
                case 'expiring_soon':
                    $query->whereBetween('date_expiration', [now(), now()->addDays(30)]);
                    break;
            }
        }

        if ($request->has('beneficiaires') && $request->beneficiaires) {
            switch ($request->beneficiaires) {
                case '1-2':
                    $query->withCount('adherents')->having('adherents_count', '<=', 2);
                    break;
                case '3-5':
                    $query->withCount('adherents')->havingBetween('adherents_count', [3, 5]);
                    break;
                case '6+':
                    $query->withCount('adherents')->having('adherents_count', '>=', 6);
                    break;
            }
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->where('date_creation', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->where('date_expiration', '<=', $request->date_to);
        }

        $carnets = $query->orderBy('created_at', 'desc')->paginate(12);

        // Si c'est une requête AJAX, retourner JSON
        if ($request->ajax()) {
            return response()->json([
                'carnets' => $carnets->items(),
                'pagination' => [
                    'current_page' => $carnets->currentPage(),
                    'last_page' => $carnets->lastPage(),
                    'total' => $carnets->total(),
                    'per_page' => $carnets->perPage(),
                    'from' => $carnets->firstItem(),
                    'to' => $carnets->lastItem()
                ]
            ]);
        }

        return view('gerant.adherents.carnet.index', compact('carnets'));
    }

    /**
     * Recherche AJAX
     */
    public function search(Request $request)
    {
        $query = Carnet::with(['adherentPrincipal.user', 'adherents']);

        // Recherche
        if ($request->has('query') && $request->query) {
            $search = $request->query;
            $query->whereHas('adherentPrincipal.user', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('numero_carnet', 'like', "%{$search}%");
        }

        // Appliquer les filtres
        if ($request->has('filters')) {
            $filters = $request->filters;

            if (!empty($filters['status'])) {
                switch ($filters['status']) {
                    case 'active':
                        $query->where('date_expiration', '>', now());
                        break;
                    case 'expired':
                        $query->where('date_expiration', '<=', now());
                        break;
                }
            }

            if (!empty($filters['beneficiaires'])) {
                switch ($filters['beneficiaires']) {
                    case '1-2':
                        $query->withCount('adherents')->having('adherents_count', '<=', 2);
                        break;
                    case '3-5':
                        $query->withCount('adherents')->havingBetween('adherents_count', [3, 5]);
                        break;
                    case '6+':
                        $query->withCount('adherents')->having('adherents_count', '>=', 6);
                        break;
                }
            }

            if (!empty($filters['date_from'])) {
                $query->where('date_creation', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $query->where('date_expiration', '<=', $filters['date_to']);
            }
        }

        $carnets = $query->orderBy('created_at', 'desc')->paginate(12);

        // Transformer les données pour le frontend
        $transformedCarnets = $carnets->map(function ($carnet) {
            return [
                'id' => $carnet->id,
                'numero_carnet' => $carnet->numero_carnet,
                'date_creation' => $carnet->date_creation,
                'date_expiration' => $carnet->date_expiration,
                'beneficiaires_count' => $carnet->adherents->count(),
                'adherent_principal' => [
                    'nom' => $carnet->adherentPrincipal->user->nom,
                    'prenom' => $carnet->adherentPrincipal->user->prenom,
                    'photo_url' => asset('storage/' . $carnet->adherentPrincipal->photoProfil)
                ]
            ];
        });

        return response()->json([
            'carnets' => $transformedCarnets,
            'pagination' => [
                'current_page' => $carnets->currentPage(),
                'last_page' => $carnets->lastPage(),
                'total' => $carnets->total(),
                'per_page' => $carnets->perPage(),
                'from' => $carnets->firstItem(),
                'to' => $carnets->lastItem()
            ]
        ]);
    }

    /**
     * Suggestions de recherche
     */
    public function searchSuggestions(Request $request)
    {
        $query = $request->get('query', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $suggestions = Carnet::with('adherentPrincipal.user')
            ->whereHas('adherentPrincipal.user', function ($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                    ->orWhere('prenom', 'like', "%{$query}%");
            })
            ->orWhere('numero_carnet', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function ($carnet) {
                return [
                    'id' => $carnet->id,
                    'text' => $carnet->adherentPrincipal->user->nom . ' ' . $carnet->adherentPrincipal->user->prenom,
                    'numero' => $carnet->numero_carnet,
                    'type' => 'carnet'
                ];
            });

        return response()->json($suggestions);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $adherentsPrincipaux = AdherentPrincipal::with('user')
            ->whereDoesntHave('carnet')
            ->get();

        return response()->json([
            'adherents' => $adherentsPrincipaux->map(function ($adherent) {
                return [
                    'id' => $adherent->id,
                    'nom' => $adherent->user->nom . ' ' . $adherent->user->prenom,
                    'email' => $adherent->user->email
                ];
            })
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'adherent_principal_id' => 'required|exists:adherent_principals,id',
            'date_expiration' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            // Vérifier que l'adhérent n'a pas déjà un carnet
            $adherentPrincipal = AdherentPrincipal::findOrFail($validated['adherent_principal_id']);
            if ($adherentPrincipal->carnet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet adhérent possède déjà un carnet'
                ], 400);
            }

            // Générer le numéro de carnet
            $prefixe = '#POUT-';
            $annee = now()->year;
            $nbCarnets = Carnet::whereYear('created_at', $annee)->count() + 1;
            $numero = str_pad($nbCarnets, 3, '0', STR_PAD_LEFT);
            $numero_carnet = $prefixe . $annee . '-' . $numero;

            // Créer le carnet
            $carnet = Carnet::create([
                'adherent_principal_id' => $validated['adherent_principal_id'],
                'numero_carnet' => $numero_carnet,
                'date_creation' => now(),
                'date_expiration' => $validated['date_expiration'],
                'notes' => $validated['notes'] ?? null
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Carnet créé avec succès',
                'carnet' => $carnet->load('adherentPrincipal.user')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du carnet: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $carnet = Carnet::with(['adherentPrincipal.user'])->findOrFail($id);
        $adherents = Adherent::with('user')->where('carnet_id', $carnet->id)->get();
        $nombreAdherents = $adherents->count();

        return view('gerant.adherents.carnet.infoCarnet', compact('carnet', 'adherents', 'nombreAdherents'));
    }

    /**
     * Informations de l'adhérent principal (AJAX)
     */
    public function principalInfo($id)
    {
        $carnet = Carnet::with('adherentPrincipal.user')->findOrFail($id);
        $adherentPrincipal = $carnet->adherentPrincipal;

        return response()->json([
            'success' => true,
            'data' => [
                'nom' => $adherentPrincipal->user->nom,
                'prenom' => $adherentPrincipal->user->prenom,
                'email' => $adherentPrincipal->user->email,
                'telephone' => $adherentPrincipal->telephone,
                'date_naissance' => $adherentPrincipal->date_naissance,
                'lieu_naissance' => $adherentPrincipal->lieu_naissance,
                'numCni' => $adherentPrincipal->numCni,
                'photo_url' => asset('storage/' . $adherentPrincipal->photoProfil),
                'date_entree' => $adherentPrincipal->date_entree,
                'carnet' => [
                    'numero' => $carnet->numero_carnet,
                    'date_creation' => $carnet->date_creation,
                    'date_expiration' => $carnet->date_expiration,
                    'status' => $carnet->date_expiration > now() ? 'active' : 'expired'
                ]
            ]
        ]);
    }

    /**
     * Liste des bénéficiaires d'un carnet
     */
    public function beneficiaires($id)
    {
        $carnet = Carnet::findOrFail($id);
        $adherents = Adherent::with('user')->where('carnet_id', $carnet->id)->get();

        return response()->json([
            'success' => true,
            'data' => $adherents->map(function ($adherent) {
                return [
                    'id' => $adherent->id,
                    'nom' => $adherent->user->nom,
                    'prenom' => $adherent->user->prenom,
                    'code_beneficiaire' => $adherent->code_beneficiaire,
                    'date_naissance' => $adherent->date_naissance,
                    'photo_url' => $adherent->photoProfil ? asset('storage/' . $adherent->photoProfil) : null
                ];
            })
        ]);
    }

    /**
     * Nombre de bénéficiaires
     */
    public function beneficiairesCount($id)
    {
        $count = Adherent::where('carnet_id', $id)->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Statistiques du dashboard
     */
    public function dashboardStats()
    {
        $stats = [
            'total_carnets' => Carnet::count(),
            'carnets_actifs' => Carnet::where('date_expiration', '>', now())->count(),
            'carnets_expires' => Carnet::where('date_expiration', '<=', now())->count(),
            'carnets_expire_bientot' => Carnet::whereBetween('date_expiration', [now(), now()->addDays(30)])->count(),
            'total_beneficiaires' => Adherent::count(),
            'nouveaux_ce_mois' => Carnet::whereMonth('created_at', now()->month)->count()
        ];

        return response()->json(['success' => true, 'stats' => $stats]);
    }

    /**
     * Export des carnets
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $filters = $request->get('filters', []);

        // Appliquer les filtres
        $query = Carnet::with(['adherentPrincipal.user', 'adherents']);

        // Logique d'export selon le format
        switch ($format) {
            case 'pdf':
                return $this->exportPdf($query);
            case 'excel':
                return $this->exportExcel($query);
            case 'csv':
                return $this->exportCsv($query);
            default:
                return response()->json(['success' => false, 'message' => 'Format non supporté'], 400);
        }
    }

    /**
     * Suppression en lot
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->get('ids', []);

        try {
            DB::beginTransaction();

            // Vérifier que les carnets peuvent être supprimés
            $carnetsWithBeneficiaires = Carnet::whereIn('id', $ids)
                ->withCount('adherents')
                ->having('adherents_count', '>', 0)
                ->count();

            if ($carnetsWithBeneficiaires > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Certains carnets contiennent des bénéficiaires et ne peuvent pas être supprimés'
                ], 400);
            }

            Carnet::whereIn('id', $ids)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($ids) . ' carnet(s) supprimé(s) avec succès'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }

    /**
     * Extension en lot des dates d'expiration
     */
    public function bulkExtend(Request $request)
    {
        $ids = $request->get('ids', []);
        $months = $request->get('months', 12);

        try {
            DB::beginTransaction();

            Carnet::whereIn('id', $ids)->update([
                'date_expiration' => DB::raw("DATE_ADD(date_expiration, INTERVAL {$months} MONTH)")
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($ids) . ' carnet(s) prolongé(s) de ' . $months . ' mois'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la prolongation'
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $carnet = Carnet::with('adherentPrincipal.user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'carnet' => $carnet
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'date_expiration' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            $carnet = Carnet::findOrFail($id);
            $carnet->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Carnet mis à jour avec succès',
                'carnet' => $carnet->load('adherentPrincipal.user')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $carnet = Carnet::findOrFail($id);

            // Vérifier s'il y a des adhérents liés
            if ($carnet->adherents()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer un carnet qui contient des bénéficiaires'
                ], 400);
            }

            $carnet->delete();

            return response()->json([
                'success' => true,
                'message' => 'Carnet supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }

    /**
     * Validation du numéro de carnet
     */
    public function validateNumero(Request $request)
    {
        $numero = $request->get('numero');
        $exists = Carnet::where('numero_carnet', $numero)->exists();

        return response()->json([
            'valid' => !$exists,
            'message' => $exists ? 'Ce numéro de carnet existe déjà' : 'Numéro disponible'
        ]);
    }

    // Méthodes privées pour l'export
    private function exportPdf($query)
    {
        // Implémentation de l'export PDF
        // Utiliser une librairie comme DomPDF ou TCPDF
    }

    private function exportExcel($query)
    {
        // Implémentation de l'export Excel
        // Utiliser Laravel Excel
    }

    private function exportCsv($query)
    {
        // Implémentation de l'export CSV
    }
}
