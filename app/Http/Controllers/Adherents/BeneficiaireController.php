<?php

namespace App\Http\Controllers\Adherents;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BeneficiaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $adherents = Adherent::with(['user'])->paginate(10);
        return view('gerant.adherents.beneficiaires.index', compact('adherents'));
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
        // $gerant = auth()->user(); // le gérant connecté
        $validated = $request->validate([
            'nom' => 'required|string|max:20',
            'prenom' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'carnet_id' => 'required|exists:carnets,id',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:30',
            'photoProfil' => 'required|image|mimes:jpeg,png,jpg|max:2048', // ajouté
        ]);
        $validated['photoProfil'] = $request->file('photoProfil')->store('photoProfil', 'public');

        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profil' => Profil::Default->value,
        ]);

        Adherent::create([
            'user_id' => $user->id,
            'carnet_id' => $validated['carnet_id'],
            'date_ajout' => now(),
            'date_naissance' => $validated['date_naissance'],
            'photoProfil' => $validated['photoProfil'],
        ]);

        return redirect()->back()->with('success', 'Compte  Bénéficiaires créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Adherent $adherent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Adherent $adherent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Adherent $adherent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Adherent $adherent)
    {
        //
    }
}
