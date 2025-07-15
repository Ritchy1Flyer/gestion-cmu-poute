<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\Beneficiaire;
use App\Models\Carnet;
use App\Models\Cotisation;
use App\Models\DemandeBonPharmacie;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GerantDashboardController extends Controller
{
    public function index()
    {
        // Statistiques principales
        $stats = [
            'adherents' => [
                'total' => Adherent::count(),
                'new_this_month' => Adherent::whereMonth('created_at', now()->month)->count(),
            ],
            'beneficiaires' => [
                'total' => Beneficiaire::count(),
                'new_this_month' => Beneficiaire::whereMonth('created_at', now()->month)->count(),
            ],
            'carnets' => [
                'actifs' => Carnet::whereHas('beneficiaires')->count(),
                'familial' => Carnet::where('type_carnet', 'FAMILIAL')->count(),
                'eleve' => Carnet::where('type_carnet', 'ELEVE')->count(),
            ],
            'demandes' => [
                'pending' => DemandeBonPharmacie::where('status', 'pending')->count(),
                'total' => DemandeBonPharmacie::count(),
            ],
            'cotisations' => [
                'expires' => Cotisation::whereRaw('
                    CASE 
                        WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                        WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                        ELSE true
                    END
                ')->count(),
                'aucune' => Beneficiaire::doesntHave('cotisations')->count(),
            ],
            'revenus' => [
                'mois' => Cotisation::whereMonth('date_paiement', now()->month)->sum('montant'),
                'objectif' => 3200000,
                'pourcentage' => 75,
                'restant' => 750000,
            ]
        ];

        // Demandes de pharmacie récentes
        $demandesPharmacie = DemandeBonPharmacie::with(['beneficiaire.user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Données pour les graphiques
        $chartData = [
            'cotisations' => $this->getCotisationsChartData(),
        ];

        return view('gerant.dashboard', compact('stats', 'demandesPharmacie', 'chartData'));
    }

    private function getCotisationsChartData()
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $montant = Cotisation::whereYear('date_paiement', $date->year)
                ->whereMonth('date_paiement', $date->month)
                ->sum('montant');

            $data[] = [
                'mois' => $date->format('M'),
                'montant' => (int) $montant
            ];
        }

        return $data;
    }

    public function getNotifications()
    {
        return response()->json([
            'demandes_pending' => DemandeBonPharmacie::where('status', 'pending')->count(),
            'cotisations_expires' => Cotisation::whereRaw('
                CASE 
                    WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                    WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                    ELSE true
                END
            ')->count(),
        ]);
    }
}
