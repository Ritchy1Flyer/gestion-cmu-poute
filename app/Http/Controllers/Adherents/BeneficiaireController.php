<?php

namespace App\Http\Controllers\Adherents;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class BeneficiaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('gerant.adherents.beneficiaires.index');
    }

    /**
     * Store a newly created resource in storage.
     * Cette méthode sera utilisée au niveau de la page carnet.show
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:20',
            'prenom' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'carnet_id' => 'required|exists:carnets,id',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:30',
            'photoProfil' => 'required|image|mimes:jpeg,png,jpg|max:4048',
        ]);

        $validated['photoProfil'] = $request->file('photoProfil')->store('photoProfil', 'public');

        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profil' => Profil::Default->value,
        ]);

        // === Construction du code_beneficiaire ===
        $prefixe = '07TH';          // Fixe
        $position = '02';           // Toujours "02"
        $idCarnet = '01';           // Toujours "01"

        // Génération automatique de la partie centrale via date + heure
        $now = Carbon::now();
        $jour = $now->format('d');      // Ex: 04
        $mois = $now->format('m');      // Ex: 06
        $heure = $now->format('H');     // Ex: 14
        $minute = $now->format('i');    // Ex: 50
        $seconde = $now->format('s');   // Ex: 18

        // Optionnel : compteur global ou ID auto pour éviter doublon
        $globalId = str_pad(Adherent::count() + 1, 2, '0', STR_PAD_LEFT); // Ex: 46
        $partieVariable = $jour . $mois . $heure . $minute . $seconde . $globalId;

        // Final
        $code_beneficiaire = "$prefixe$partieVariable $position $idCarnet";

        Adherent::create([
            'user_id' => $user->id,
            'carnet_id' => $validated['carnet_id'],
            'date_entree' => now(),
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'code_beneficiaire' => $code_beneficiaire,
            'photoProfil' => $validated['photoProfil'],
        ]);

        return redirect()->back()->with('success', 'Compte Bénéficiaires créé avec succès!');
    }

    /**
     * Display the specified resource.
     * Cette méthode sera utilisée au niveau de la page carnet.show
     */
    public function show(Adherent $adherent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * Cette méthode sera utilisée au niveau de la page carnet.show
     */
    public function edit(Adherent $adherent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * Cette méthode sera utilisée au niveau de la page carnet.show
     */
    public function update(Request $request, Adherent $adherent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * Cette méthode sera utilisée au niveau de la page carnet.show
     */
    public function destroy(Adherent $adherent)
    {
        // Vérifier s'il a des cotisations
        if ($adherent->cotisations()->exists()) {
            return redirect()->back()->with('error', "Impossible de supprimer cet adhérent : il a déjà effectué des cotisations.");
        }

        // Supprimer l'adhérent
        $adherent->delete();

        return redirect()->back()->with('success', "Adhérent supprimé avec succès.");
    }
}
