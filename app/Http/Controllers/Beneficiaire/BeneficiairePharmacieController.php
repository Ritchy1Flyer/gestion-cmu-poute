<?php

namespace App\Http\Controllers\Beneficiaire;

use App\Http\Controllers\Controller;
use App\Models\DemandeBonPharmacie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class BeneficiairePharmacieController extends Controller
{
    // public function index()
    // {
    //     return view('beneficiaire.index');
    // }

    // public function create()
    // {
    //     return view('beneficiaire.create');
    // }

    public function index()
    {
        $user = Auth::user();
        $beneficiaire = $user->beneficiaires->first();

        if (!$beneficiaire) {
            return redirect()->back()->with('error', 'Aucun bénéficiaire associé à votre compte.');
        }

        $requests = DemandeBonPharmacie::where('beneficiaire_id', $beneficiaire->id)
            ->with(['lignesDemandes.medicament', 'processedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('beneficiaire.index', compact('requests'));
    }

    public function show(DemandeBonPharmacie $pharmacyRequest)
    {
        $user = Auth::user();
        $beneficiaire = $user->beneficiaires->first();

        // Vérifier que la demande appartient à l'utilisateur connecté
        if ($pharmacyRequest->beneficiaire_id !== $beneficiaire->id) {
            abort(403, 'Accès non autorisé à cette demande.');
        }

        $pharmacyRequest->load([
            'lignesDemandes.medicament',
            'processedBy'
        ]);

        return view('beneficiaire.show', compact('pharmacyRequest'));
    }

    public function create()
    {
        return view('beneficiaire.create');
    }
}
