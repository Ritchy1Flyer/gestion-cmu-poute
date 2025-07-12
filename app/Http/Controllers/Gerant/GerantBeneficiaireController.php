<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beneficiaire;
use App\Models\User;
use App\Notifications\UserRegistered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class GerantBeneficiaireController extends Controller
{

    public function index()
    {
        return view('gerant.adherents.beneficiaires.index');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'carnet_id' => 'required|exists:carnets,id',
            'nom' => 'required|string|max:20',
            'prenom' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'profil' => 'required|string|max:15',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:30',
            'adresse' => 'required|string|max:200',
            'telephone' => 'nullable|string|max:20',
            'photoProfil' => 'required|image|mimes:jpeg,png,jpg|max:4048',
        ]);

        $validated['photoProfil'] = $request->file('photoProfil')->store('photoProfil', 'public');
        // Générer un mot de passe aléatoire
        $password = Str::random(12);

        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'profil' => $validated['profil'],
            'telephone' => $validated['telephone'],
            'adresse' => $validated['adresse'],
            'password' => Hash::make($password),
            'email_verified_at' => now(),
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
        $globalId = str_pad(Beneficiaire::count() + 1, 2, '0', STR_PAD_LEFT); // Ex: 46
        $partieVariable = $jour . $mois . $heure . $minute . $seconde . $globalId;

        // Final
        $code_beneficiaire = "$prefixe$partieVariable $position $idCarnet";

        Beneficiaire::create([
            'user_id' => $user->id,
            'carnet_id' => $validated['carnet_id'],
            'date_entree' => now(),
            'lieu_naissance' => $validated['lieu_naissance'],
            'code_beneficiaire' => $code_beneficiaire,
            'photoProfil' => $validated['photoProfil'],
        ]);
        // Envoyer la notification
        $user->notify(new UserRegistered($user, $password));

        return redirect()->back()->with('success', 'Compte Bénéficiaires créé avec succès!');
    }


    public function destroy(Beneficiaire $beneficiaire)
    {
        // Vérifier s'il a des cotisations
        if ($beneficiaire->cotisations()->exists()) {
            return redirect()->back()->with('error', "Impossible de supprimer cet adhérent : il a déjà effectué des cotisations.");
        }

        // Supprimer l'adhérent
        $beneficiaire->delete();

        return redirect()->back()->with('success', "Adhérent supprimé avec succès.");
    }
}
