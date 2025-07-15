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
        \DB::transaction(function () use ($validated, $adherent) {
            $validated['code_beneficiaire'] = $adherent->code_beneficiaire;
            $validated['carnet_id'] = $adherent->carnet_id;
            $validated['date_paiement'] = now();
            $validated['typePaiement'] = EnumTypeCotisation::Gerant->value;

            $periodicite = $validated['periodicite'];
            $datePaiement = Carbon::parse($validated['date_paiement']);

            // Calcul optimisé de la date d'expiration
            $validated['date_expiration'] = match (strtolower($periodicite)) {
                'annuelle' => $datePaiement->copy()->addYear(),
                'semestrielle' => $datePaiement->copy()->addMonths(6),
                default => $datePaiement->copy()->addMonths(6)
            };

            Cotisation::create($validated);
        });

        return redirect()->back()->with('success', 'Cotisation enregistrée avec succès.');
    }

    /**
     * Méthode optimisée pour récupérer les statistiques
     */
    public function getStats()
    {
        return \Cache::remember('cotisation_stats', 300, function () {
            return [
                'total_adherents' => Adherent::count(),
                'total_cotisations' => Cotisation::count(),
                'montant_total' => Cotisation::sum('montant'),
                'cotisations_expires' => Cotisation::whereRaw('
                    CASE 
                        WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                        WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                        ELSE true
                    END
                ')->count()
            ];
        });
    }
}
