<?php

namespace App\Http\Controllers\Adherents;

use App\Enums\CarnetType;
use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\AdherentPrincipal;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;

class AdherentPrincipalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $typeCarnet = CarnetType::cases();
        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return $profil === Profil::AdherantPrincipal;
        });

        // Récupération des adhérents avec filtres
        $adherents = $this->getFilteredAdherents($request);

        // Statistiques
        $stats = $this->getStatistics();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $adherents->items(),
                'pagination' => [
                    'current_page' => $adherents->currentPage(),
                    'last_page' => $adherents->lastPage(),
                    'per_page' => $adherents->perPage(),
                    'total' => $adherents->total(),
                    'from' => $adherents->firstItem(),
                    'to' => $adherents->lastItem()
                ],
                'stats' => $stats
            ]);
        }

        return view('gerant.adherents.principal.index', compact(
            'typeCarnet',
            'allowedProfils',
            'adherents',
            'stats'
        ));
    }

    /**
     * Filtrage et recherche des adhérents
     */
    private function getFilteredAdherents(Request $request)
    {
        $query = AdherentPrincipal::with(['user', 'carnet']);

        // Recherche globale
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('user', function (Builder $q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                    ->orWhere('prenom', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })->orWhere('telephone', 'LIKE', "%{$search}%")
                ->orWhere('numCni', 'LIKE', "%{$search}%");
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $status = $request->get('status');
            switch ($status) {
                case 'active':
                    $query->whereHas('user', function (Builder $q) {
                        $q->whereNotNull('email_verified_at');
                    });
                    break;
                case 'inactive':
                    $query->whereHas('user', function (Builder $q) {
                        $q->whereNull('email_verified_at');
                    });
                    break;
                case 'pending':
                    $query->where('created_at', '>', now()->subDays(7))
                        ->whereHas('user', function (Builder $q) {
                            $q->whereNull('email_verified_at');
                        });
                    break;
            }
        }

        // Filtre par type de carnet
        if ($request->filled('carnet_type')) {
            $query->whereHas('carnet', function (Builder $q) use ($request) {
                $q->where('type_carnet', $request->get('carnet_type'));
            });
        }

        // Filtre par période
        if ($request->filled('date_from')) {
            $query->whereDate('date_entree', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date_entree', '<=', $request->get('date_to'));
        }

        // Filtre par âge
        if ($request->filled('age_min')) {
            $maxBirthDate = now()->subYears($request->get('age_min'));
            $query->whereDate('date_naissance', '<=', $maxBirthDate);
        }

        if ($request->filled('age_max')) {
            $minBirthDate = now()->subYears($request->get('age_max'));
            $query->whereDate('date_naissance', '>=', $minBirthDate);
        }

        // Tri
        $sortColumn = $request->get('sort_column', 'date_entree');
        $sortDirection = $request->get('sort_direction', 'desc');

        if (in_array($sortColumn, ['nom', 'prenom', 'email'])) {
            $query->join('users', 'adherent_principals.user_id', '=', 'users.id')
                ->orderBy("users.{$sortColumn}", $sortDirection)
                ->select('adherent_principals.*');
        } else {
            $query->orderBy($sortColumn, $sortDirection);
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        return $query->paginate($perPage)->appends($request->query());
    }

    /**
     * Statistiques pour le dashboard
     */
    private function getStatistics()
    {
        $total = AdherentPrincipal::count();
        $active = AdherentPrincipal::whereHas('user', function (Builder $q) {
            $q->whereNotNull('email_verified_at');
        })->count();

        $thisMonth = AdherentPrincipal::whereMonth('date_entree', now()->month)
            ->whereYear('date_entree', now()->year)
            ->count();

        $pending = AdherentPrincipal::where('created_at', '>', now()->subDays(7))
            ->whereHas('user', function (Builder $q) {
                $q->whereNull('email_verified_at');
            })->count();

        return [
            'total' => $total,
            'active' => $active,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
            'this_month' => $thisMonth,
            'pending' => $pending,
            'growth' => $this->calculateGrowthRate()
        ];
    }

    /**
     * Calcul du taux de croissance
     */
    private function calculateGrowthRate()
    {
        $currentMonth = AdherentPrincipal::whereMonth('date_entree', now()->month)
            ->whereYear('date_entree', now()->year)
            ->count();

        $lastMonth = AdherentPrincipal::whereMonth('date_entree', now()->subMonth()->month)
            ->whereYear('date_entree', now()->subMonth()->year)
            ->count();

        if ($lastMonth == 0) return $currentMonth > 0 ? 100 : 0;

        return round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1);
    }

    /**
     * Recherche AJAX pour suggestions
     */
    public function search(Request $request)
    {
        $term = $request->get('term');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $adherents = AdherentPrincipal::with(['user'])
            ->whereHas('user', function (Builder $q) use ($term) {
                $q->where('nom', 'LIKE', "%{$term}%")
                    ->orWhere('prenom', 'LIKE', "%{$term}%")
                    ->orWhere('email', 'LIKE', "%{$term}%");
            })
            ->orWhere('telephone', 'LIKE', "%{$term}%")
            ->limit(10)
            ->get()
            ->map(function ($adherent) {
                return [
                    'id' => $adherent->id,
                    'name' => $adherent->user->nom . ' ' . $adherent->user->prenom,
                    'email' => $adherent->user->email,
                    'telephone' => $adherent->telephone
                ];
            });

        return response()->json($adherents);
    }

    /**
     * Actions en lot
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:adherent_principals,id'
        ]);

        $count = 0;

        switch ($validated['action']) {
            case 'activate':
                $count = User::whereIn('id', function ($query) use ($validated) {
                    $query->select('user_id')
                        ->from('adherent_principals')
                        ->whereIn('id', $validated['ids']);
                })->update(['email_verified_at' => now()]);
                break;

            case 'deactivate':
                $count = User::whereIn('id', function ($query) use ($validated) {
                    $query->select('user_id')
                        ->from('adherent_principals')
                        ->whereIn('id', $validated['ids']);
                })->update(['email_verified_at' => null]);
                break;

            case 'delete':
                $adherents = AdherentPrincipal::whereIn('id', $validated['ids'])->get();
                foreach ($adherents as $adherent) {
                    $adherent->user->delete();
                    $adherent->delete();
                    $count++;
                }
                break;
        }

        return response()->json([
            'success' => true,
            'message' => "Action effectuée sur {$count} adhérent(s)",
            'count' => $count
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'date_naissance' => 'required|date|before:-18 years',
            'lieu_naissance' => 'required|string|max:30',
            'telephone' => 'required|string|max:20|unique:adherent_principals,telephone',
            'numCni' => 'required|string|max:13|unique:adherent_principals,numCni',
            'photoProfil' => 'nullable|image|mimes:jpeg,png,jpg|max:4048',
            'type_carnet' => 'required|in:' . implode(',', array_column(CarnetType::cases(), 'value')),
        ]);

        // Gestion de la photo
        if ($request->hasFile('photoProfil')) {
            $photoPath = $request->file('photoProfil')->store('photoProfil', 'public');
            $validated['photoProfil'] = $photoPath;
        }

        // Création de l'utilisateur
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profil' => Profil::AdherantPrincipal->value,
        ]);

        // Création de l'adhérent principal
        $adherentPrincipal = AdherentPrincipal::create([
            'user_id' => $user->id,
            'date_entree' => now(),
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'telephone' => $validated['telephone'],
            'numCni' => $validated['numCni'],
            'photoProfil' => $validated['photoProfil'] ?? null,
        ]);

        // Génération du numéro de carnet
        $prefixe = '#POUT-';
        $annee = Carbon::now()->year;
        $nbCarnets = Carnet::whereYear('created_at', $annee)->count() + 1;
        $numero = str_pad($nbCarnets, 3, '0', STR_PAD_LEFT);
        $numero_carnet = $prefixe . $annee . '-' . $numero;

        // Création du carnet
        $carnet = Carnet::create([
            'adherent_principal_id' => $adherentPrincipal->id,
            'numero_carnet' => $numero_carnet,
            'type_carnet' => $validated['type_carnet'],
            'date_creation' => now(),
            'date_expiration' => now()->addYear(),
        ]);

        // Génération du code bénéficiaire
        $prefixe = '07TH';
        $position = '02';
        $idCarnet = '01';
        $now = Carbon::now();
        $jour = $now->format('d');
        $mois = $now->format('m');
        $heure = $now->format('H');
        $minute = $now->format('i');
        $seconde = $now->format('s');
        $globalId = str_pad(Adherent::count() + 1, 2, '0', STR_PAD_LEFT);
        $partieVariable = $jour . $mois . $heure . $minute . $seconde . $globalId;
        $code_beneficiaire = "$prefixe$partieVariable $position $idCarnet";

        // Création de l'adhérent simple
        Adherent::create([
            'user_id' => $user->id,
            'carnet_id' => $carnet->id,
            'date_entree' => now(),
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'code_beneficiaire' => $code_beneficiaire,
            'photoProfil' => $validated['photoProfil'] ?? null,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Adhérent créé avec succès!',
                'adherent' => $adherentPrincipal->load(['user', 'carnet'])
            ]);
        }

        return redirect()->back()->with('success', 'Compte Adherent Principal créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AdherentPrincipal $adherentPrincipal)
    {
        $adherentPrincipal->load(['user', 'carnet']);

        return response()->json([
            'success' => true,
            'adherent' => $adherentPrincipal
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdherentPrincipal $adherentPrincipal)
    {
        $adherentPrincipal->load(['user', 'carnet']);

        return response()->json([
            'success' => true,
            'adherent' => $adherentPrincipal
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdherentPrincipal $adherentPrincipal)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $adherentPrincipal->user_id,
            'date_naissance' => 'required|date|before:-18 years',
            'lieu_naissance' => 'required|string|max:30',
            'telephone' => 'required|string|max:20|unique:adherent_principals,telephone,' . $adherentPrincipal->id,
            'numCni' => 'required|string|max:13|unique:adherent_principals,numCni,' . $adherentPrincipal->id,
            'photoProfil' => 'nullable|image|mimes:jpeg,png,jpg|max:4048',
        ]);

        // Gestion de la photo
        if ($request->hasFile('photoProfil')) {
            $photoPath = $request->file('photoProfil')->store('photoProfil', 'public');
            $validated['photoProfil'] = $photoPath;
        }

        // Mise à jour de l'utilisateur
        $adherentPrincipal->user->update([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
        ]);

        // Mise à jour de l'adhérent
        $adherentPrincipal->update([
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'telephone' => $validated['telephone'],
            'numCni' => $validated['numCni'],
            'photoProfil' => $validated['photoProfil'] ?? $adherentPrincipal->photoProfil,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Adhérent mis à jour avec succès!',
                'adherent' => $adherentPrincipal->load(['user', 'carnet'])
            ]);
        }

        return redirect()->back()->with('success', 'Adhérent mis à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdherentPrincipal $adherentPrincipal)
    {
        $adherentPrincipal->user->delete();
        $adherentPrincipal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Adhérent supprimé avec succès!'
        ]);
    }

    /**
     * Export des données
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $adherents = $this->getFilteredAdherents($request);

        $filename = 'adherents_' . now()->format('Y-m-d_H-i-s') . '.' . $format;

        // Logique d'export selon le format
        // À implémenter selon vos besoins

        return response()->json([
            'success' => true,
            'message' => 'Export en cours...',
            'filename' => $filename
        ]);
    }
}
