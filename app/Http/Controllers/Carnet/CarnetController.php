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

class CarnetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carnets = Carnet::with('adherentPrincipal.user')->paginate(10); // eager loading
        return view('gerant.adherents.carnet.index', compact('carnets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gerant.adherents.carnet.infoCarnet');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$gerant = auth()->user(); // le gérant connecté

        // 📋 Validation des données du nouvel adhérent principal
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:30',
            'telephone' => 'required|string|max:20',
            'numCni' => 'required|string|max:13',
        ]);
        $validated['photoProfil'] = $request->file('photoProfil')->store('photoProfil', 'public');

        // 1️⃣ Créer le User
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profil' => Profil::AdherantPrincipal->value, // Profil enum
        ]);

        // 2️⃣ Créer l’AdherentPrincipal
        $adherentPrincipal = AdherentPrincipal::create([
            'user_id' => $user->id,
            'date_entree' => now(),
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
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
        Adherent::create([
            'user_id' => $user->id,
            'carnet_id' => $carnet->id,
            'date_ajout' => now(),
            'date_naissance' => $validated['date_naissance'],
            'photoProfil' => $validated['photoProfil'],
        ]);

        return redirect()->back()->with('success', 'Compte créé avec succès!');
    }


    /**
     * Display the specified resource.
     */

    public function show($id)
    {
        $carnet = Carnet::with(['adherentPrincipal.user'])->findOrFail($id);

        // Tous les adhérents simples liés à ce carnet
        $adherents = Adherent::with('user')
            ->where('carnet_id', $carnet->id)
            ->get();
        $nombreAdherents = $adherents->count();

        return view('gerant.adherents.carnet.infoCarnet', compact('carnet', 'adherents', 'nombreAdherents'));
    }

    // public function show(Carnet $id)
    // {
    //     $carnet = Carnet::with(['adherentPrincipal.user', 'adherentsSimples.user'])->findOrFail($id);
    //     return view('gerant.adherents.carnet.infoCarnet', compact('carnet'));
    // }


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
