<?php

namespace App\Http\Controllers\Beneficiaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beneficiaire;
use App\Models\DemandeBonPharmacie;
use App\Models\Document;
use App\Models\AttestationSoins;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class BeneficiaireDashboardController extends Controller
{


    public function index()
    {
        $user = Auth::user();
        $beneficiaire = $user->beneficiaires->first();

        if (!$beneficiaire) {
            return redirect()->route('profile.complete')->with('warning', 'Veuillez compléter votre profil de bénéficiaire.');
        }

        // Statistiques des demandes de pharmacie
        $pharmacyStats = $this->getPharmacyStats($beneficiaire);

        // Statistiques des documents
        $documentStats = $this->getDocumentStats($beneficiaire);

        // Statut des cotisations
        $cotisationStatus = $this->getCotisationStatus($beneficiaire);

        // Demandes récentes
        $recentRequests = $this->getRecentRequests($beneficiaire);

        // Notifications récentes
        $notifications = $this->getRecentNotifications($user);

        // Informations du carnet
        $carnetInfo = $this->getCarnetInfo($beneficiaire);

        //dd($carnetInfo);
        return view('beneficiaire.dashboard', compact(
            'beneficiaire',
            'pharmacyStats',
            'documentStats',
            'cotisationStatus',
            'recentRequests',
            'notifications',
            'carnetInfo'
        ));
    }

    private function getPharmacyStats($beneficiaire)
    {
        $requests = DemandeBonPharmacie::where('beneficiaire_id', $beneficiaire->id);

        $total = $requests->count();
        $pending = $requests->where('status', 'pending')->count();
        $approved = $requests->where('status', 'approved')->count();
        $rejected = $requests->where('status', 'rejected')->count();
        $partial = $requests->where('status', 'partial')->count();

        $totalAmount = $requests->sum('estimated_amount');
        $approvedAmount = $requests->where('status', 'approved')->sum('estimated_amount');

        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
            'partial' => $partial,
            'total_amount' => $totalAmount,
            'approved_amount' => $approvedAmount,
            'pending_percentage' => $total > 0 ? round(($pending / $total) * 100, 1) : 0,
            'approved_percentage' => $total > 0 ? round(($approved / $total) * 100, 1) : 0,
        ];
    }

    private function getDocumentStats($beneficiaire)
    {
        $documents = Document::where('user_id', $beneficiaire->user_id);

        $total = $documents->count();
        $actifs = $documents->actifs()->count();
        $expires = $documents->expires()->count();

        // Documents par type
        $attestations = AttestationSoins::whereHas('document', function ($q) use ($beneficiaire) {
            $q->where('user_id', $beneficiaire->user_id);
        })->count();

        return [
            'total' => $total,
            'actifs' => $actifs,
            'expires' => $expires,
            'attestations' => $attestations,
            'actifs_percentage' => $total > 0 ? round(($actifs / $total) * 100, 1) : 0,
        ];
    }

    private function getCotisationStatus($beneficiaire)
    {
        $derniereCotisation = $beneficiaire->cotisations()->latest('date_paiement')->first();

        if (!$derniereCotisation) {
            return [
                'statut' => 'aucune',
                'message' => 'Aucune cotisation enregistrée',
                'class' => 'text-warning',
                'badge_class' => 'bg-warning',
                'date_expiration' => null
            ];
        }

        $dateExpiration = null;
        $isExpired = false;

        switch ($derniereCotisation->periodicite) {
            case 'Annuelle':
                $dateExpiration = Carbon::parse($derniereCotisation->date_paiement)->addYear();
                break;
            case 'Semestrielle':
                $dateExpiration = Carbon::parse($derniereCotisation->date_paiement)->addMonths(6);
                break;
        }

        if ($dateExpiration) {
            $isExpired = $dateExpiration->isPast();
        }

        return [
            'statut' => $isExpired ? 'expire' : 'paye',
            'message' => $isExpired ? 'Cotisation expirée' : 'Cotisation à jour',
            'date_expiration' => $dateExpiration,
            'montant' => $derniereCotisation->montant,
            'periodicite' => $derniereCotisation->periodicite,
            'class' => $isExpired ? 'text-danger' : 'text-success',
            'badge_class' => $isExpired ? 'bg-danger' : 'bg-success'
        ];
    }

    private function getRecentRequests($beneficiaire)
    {
        return DemandeBonPharmacie::where('beneficiaire_id', $beneficiaire->id)
            ->with(['lignesDemandes.medicament'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($request) {
                $medications = $request->lignesDemandes->pluck('medicament.nom_commercial')->take(3)->implode(', ');
                if ($request->lignesDemandes->count() > 3) {
                    $medications .= '...';
                }

                return [
                    'id' => $request->id,
                    'request_number' => $request->request_number,
                    'medications' => $medications,
                    'status' => $request->status,
                    'created_at' => $request->created_at,
                    'estimated_amount' => $request->estimated_amount,
                ];
            });
    }

    private function getRecentNotifications($user)
    {
        return $user->notifications()
            ->latest()
            ->limit(5)
            ->get();
    }

    private function getCarnetInfo($beneficiaire)
    {
        $carnet = $beneficiaire->carnet;

        if (!$carnet) {
            return null;
        }

        return [
            'numero' => $carnet->numero_carnet,
            'type' => $carnet->type_carnet,
            'status' => $carnet->status,
            'nombre_beneficiaires' => $carnet->nombre_beneficiaires,
            'is_expired' => $carnet->date_expiration && $carnet->date_expiration->isPast(),
            'date_expiration' => $carnet->date_expiration,
        ];
    }

    public function info_cmu()
    {
        return view('beneficiaire.sensibilisation-cmu');
    }
}
