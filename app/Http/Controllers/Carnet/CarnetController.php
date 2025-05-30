<?php

namespace App\Http\Controllers\Carnet;

use App\Http\Controllers\Controller;
use App\Models\Carnet;
use Illuminate\Http\Request;

class CarnetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
    {
        $gerant = auth()->user(); // le gérant connecté

        // 📋 Validation des données du nouvel adhérent principal
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'date_naissance' => 'required|date',
            'adresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'numCni' => 'required|string|max:20',
            'photoProfil' => 'required|string', // ou file si upload
        ]);

        // 1️⃣ Créer le User
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profil' => Profil::Adherent->value, // Profil enum
        ]);

        // 2️⃣ Créer l’AdherentPrincipal
        $adherentPrincipal = AdherentPrincipal::create([
            'user_id' => $user->id,
            'date_ajout' => now(),
            'date_naissance' => $validated['date_naissance'],
            'adresse' => $validated['adresse'],
            'telephone' => $validated['telephone'],
            'numCni' => $validated['numCni'],
            'photoProfil' => $validated['photoProfil'],
        ]);

        // 3️⃣ Créer le Carnet lié
        $carnet = Carnet::create([
            'adherent_principal_id' => $adherentPrincipal->id,
            'date_creation' => now(),
            'date_expiration' => now()->addYear(),
        ]);

        // 4️⃣ Ajouter comme AdherentSimple dans ce carnet
        AdherentSimple::create([
            'user_id' => $user->id,
            'carnet_id' => $carnet->id,
            'date_ajout' => now(),
            'date_naissance' => $validated['date_naissance'],
            'adresse' => $validated['adresse'],
            'telephone' => $validated['telephone'],
            'photoProfil' => $validated['photoProfil'],
        ]);

        return response()->json([
            'message' => 'Carnet et adhérent principal créés avec succès.',
            'carnet' => $carnet,
        ], 201);
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Carnet $carnet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carnet $carnet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carnet $carnet)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carnet $carnet)
    {
        //
    }
}
