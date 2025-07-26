<?php

namespace App\Http\Controllers\Paiement;

use App\Http\Controllers\Controller;
use App\Models\Beneficiaire;
use App\Models\Cotisation;
use Illuminate\Http\Request;
use App\Enums\Cotisations\EnumTypeCotisation;
use App\Enums\Cotisations\PeriodiciteCotisation;
use App\Models\Adherent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class CotisationController extends Controller
{
    public function index()
    {
        return view('gerant.adherents.cotisation.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'periodicite'   => 'required|string',
            'montant'       => 'required|numeric|min:0',
            'reference_paiement' => 'nullable|string|max:20',
            'mode_paiement' => 'nullable|string|max:20',
        ]);

        $adherent = Beneficiaire::where('user_id', $validated['user_id'])->first();

        if (!$adherent) {
            return back()->withErrors(['user_id' => 'Aucun adhérent trouvé pour cet utilisateur.']);
        }

        // Optimisation : utilisation d'une transaction
        DB::transaction(function () use ($validated, $adherent) {
            $validated['code_beneficiaire'] = $adherent->code_beneficiaire;
            $validated['carnet_id'] = $adherent->carnet_id;
            $validated['date_paiement'] = now();
            $validated['typePaiement'] = EnumTypeCotisation::Gerant->value;

            $periodicite = $validated['periodicite'];

            // Recherche de la dernière cotisation pour cet adhérent
            $derniereCotisation = Cotisation::where('code_beneficiaire', $adherent->code_beneficiaire)
                ->orderBy('date_expiration', 'desc')
                ->first();

            // Détermination de la date de début
            if ($derniereCotisation && Carbon::parse($derniereCotisation->date_expiration)->isFuture()) {
                // Si la dernière cotisation n'est pas encore expirée, 
                // la nouvelle commence à la fin de la précédente
                $dateDebut = Carbon::parse($derniereCotisation->date_expiration);
            } else {
                // Sinon, elle commence maintenant
                $dateDebut = Carbon::parse($validated['date_paiement']);
            }

            // Calcul optimisé de la date d'expiration basée sur la date de début
            $validated['date_expiration'] = match (strtolower($periodicite)) {
                'annuelle' => $dateDebut->copy()->addYear(),
                'semestrielle' => $dateDebut->copy()->addMonths(6),
                default => $dateDebut->copy()->addMonths(6)
            };

            // Ajout de la date de début effective dans les données
            // $validated['date_debut_cotisation'] = $dateDebut;

            Cotisation::create($validated);
        });

        return redirect()->back()->with('success', 'Cotisation enregistrée avec succès.');
    }

    /**
     * Méthode pour vérifier le statut d'une cotisation
     */
    public function getStatutCotisation($codeBeneficiaire)
    {
        $cotisationActive = Cotisation::where('code_beneficiaire', $codeBeneficiaire)
            ->where('date_expiration', '>', now())
            ->orderBy('date_expiration', 'desc')
            ->first();

        return $cotisationActive ? 'active' : 'expiree';
    }

    /**
     * Méthode pour obtenir la prochaine date de cotisation
     */
    public function getProchaineDateCotisation($codeBeneficiaire)
    {
        $derniereCotisation = Cotisation::where('code_beneficiaire', $codeBeneficiaire)
            ->orderBy('date_expiration', 'desc')
            ->first();

        if (!$derniereCotisation) {
            return now(); // Première cotisation
        }

        $dateExpiration = Carbon::parse($derniereCotisation->date_expiration);

        return $dateExpiration->isFuture() ? $dateExpiration : now();
    }

    /**
     * Méthode optimisée pour récupérer les statistiques
     */
    public function getStats()
    {
        return Cache::remember('cotisation_stats', 300, function () {
            return [
                'total_adherents' => Adherent::count(),
                'total_cotisations' => Cotisation::count(),
                'montant_total' => Cotisation::sum('montant'),
                'cotisations_actives' => Cotisation::where('date_expiration', '>', now())->count(),
                'cotisations_expires' => Cotisation::where('date_expiration', '<=', now())->count(),
                'revenus_mois_courant' => Cotisation::whereMonth('date_paiement', now()->month)
                    ->whereYear('date_paiement', now()->year)
                    ->sum('montant')
            ];
        });
    }

    /**
     * Méthode pour obtenir l'historique des cotisations d'un adhérent
     */
    public function getHistoriqueCotisations($codeBeneficiaire)
    {
        return Cotisation::where('code_beneficiaire', $codeBeneficiaire)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->map(function ($cotisation) {
                return [
                    'id' => $cotisation->id,
                    'montant' => $cotisation->montant,
                    'periodicite' => $cotisation->periodicite,
                    'date_paiement' => $cotisation->date_paiement,
                    'date_debut' => $cotisation->date_debut_cotisation ?? $cotisation->date_paiement,
                    'date_expiration' => $cotisation->date_expiration,
                    'statut' => Carbon::parse($cotisation->date_expiration)->isFuture() ? 'Active' : 'Expirée',
                    'jours_restants' => Carbon::parse($cotisation->date_expiration)->diffInDays(now(), false)
                ];
            });
    }
}
