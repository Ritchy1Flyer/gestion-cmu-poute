<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DemandeBonPharmacie;
use App\Models\LigneDemandeBonPharmacie;
use Illuminate\Support\Facades\DB;

class GerantPharmacyRequestController extends Controller
{


    public function index(Request $request)
    {
        $query = DemandeBonPharmacie::with(['beneficiaire.user', 'lignesDemandes'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('beneficiaire.user', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('request_number', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(15);

        // Statistiques
        $stats = [
            'pending' => DemandeBonPharmacie::where('status', 'pending')->count(),
            'approved' => DemandeBonPharmacie::where('status', 'approved')->count(),
            'rejected' => DemandeBonPharmacie::where('status', 'rejected')->count(),
            'partial' => DemandeBonPharmacie::where('status', 'partial')->count(),
        ];

        return view('gerant.pharmacy-requests.index', compact('requests', 'stats'));
    }

    public function show(DemandeBonPharmacie $pharmacyRequest)
    {
        $pharmacyRequest->load([
            'beneficiaire.user',
            'lignesDemandes.medicament',
            'processedBy'
        ]);

        return view('gerant.pharmacy-requests.show', compact('pharmacyRequest'));
    }

    public function updateMedicationStatus(Request $request, DemandeBonPharmacie $pharmacyRequest, $medicationId)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'quantity_approved' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            $ligneDemande = LigneDemandeBonPharmacie::where('demande_bon_pharmacie_id', $pharmacyRequest->id)
                ->where('medicament_id', $medicationId)
                ->firstOrFail();

            $ligneDemande->update([
                'status' => $request->status,
                'quantite_approuvee' => $request->status === 'approved' ? $request->quantity_approved : 0,
                'admin_notes' => $request->notes,
                'processed_at' => now(),
                'processed_by' => auth()->id()
            ]);

            // Mettre à jour le statut global de la demande
            $this->updateGlobalStatus($pharmacyRequest);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approveAll(DemandeBonPharmacie $pharmacyRequest)
    {
        try {
            DB::beginTransaction();

            $pharmacyRequest->lignesDemandes()
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved',
                    'quantite_approuvee' => DB::raw('quantite_demandee'),
                    'processed_at' => now(),
                    'processed_by' => auth()->id()
                ]);

            $this->updateGlobalStatus($pharmacyRequest);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tous les médicaments ont été approuvés'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'approbation: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectAll(DemandeBonPharmacie $pharmacyRequest)
    {
        try {
            DB::beginTransaction();

            $pharmacyRequest->lignesDemandes()
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'quantite_approuvee' => 0,
                    'admin_notes' => 'Rejeté en masse',
                    'processed_at' => now(),
                    'processed_by' => auth()->id()
                ]);

            $this->updateGlobalStatus($pharmacyRequest);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tous les médicaments ont été rejetés'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet: ' . $e->getMessage()
            ], 500);
        }
    }

    private function updateGlobalStatus(DemandeBonPharmacie $pharmacyRequest)
    {
        $lignes = $pharmacyRequest->lignesDemandes;
        $pending = $lignes->where('status', 'pending')->count();
        $approved = $lignes->where('status', 'approved')->count();
        $rejected = $lignes->where('status', 'rejected')->count();

        if ($pending === 0) {
            if ($approved > 0 && $rejected > 0) {
                $status = 'partial';
            } elseif ($approved > 0) {
                $status = 'approved';
            } else {
                $status = 'rejected';
            }

            $pharmacyRequest->update([
                'status' => $status,
                'processed_at' => now(),
                'processed_by' => auth()->id()
            ]);
        }
    }

    public function getNotifications()
    {
        $pendingCount = DemandeBonPharmacie::where('status', 'pending')->count();

        return response()->json([
            'pending_requests' => $pendingCount
        ]);
    }
    // public function index()
    // {
    //     $requests = DemandeBonPharmacie::with('beneficiaire.user', 'lignesDemandes.medicament')
    //         ->where('status', 'pending')
    //         ->paginate(10);

    //     return view('gerant.pharmacy-requests.index', compact('requests'));
    // }

    // public function show($id)
    // {
    //     $pharmacyRequest = DemandeBonPharmacie::with('beneficiaire.user', 'lignesDemandes.medicament')
    //         ->findOrFail($id);

    //     return view('gerant.pharmacy-requests.show', compact('pharmacyRequest'));
    // }

    // public function updateStatus(Request $request, $id)
    // {
    //     $request->validate([
    //         'status' => 'required|string',
    //         'admin_notes' => 'nullable|string'
    //     ]);

    //     $pharmacyRequest = DemandeBonPharmacie::findOrFail($id);
    //     $pharmacyRequest->update([
    //         'status' => $request->status,
    //         'admin_notes' => $request->admin_notes,
    //         'processed_by_user_id' => auth()->id(),
    //         'processed_at' => now()
    //     ]);

    //     return redirect()->route('manager.pharmacy-requests.show', $id)
    //         ->with('success', 'Demande mise à jour avec succès.');
    // }

    // public function updateMedicationStatus(Request $request, $requestId, $medicationId)
    // {
    //     $request->validate([
    //         'status' => 'required|string',
    //     ]);

    //     $ligneDemande = LigneDemandeBonPharmacie::where('demande_bon_pharmacie_id', $requestId)
    //         ->where('medicament_id', $medicationId)
    //         ->firstOrFail();

    //     $ligneDemande->update([
    //         'status' => $request->status,
    //     ]);

    //     return back()->with('success', 'Statut du médicament mis à jour avec succès.');
    // }
}
