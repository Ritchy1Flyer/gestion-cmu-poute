<?php

namespace App\Http\Controllers\Adherents;

use App\Enums\CarnetType;
use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\AdherentPrincipal;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class AdherentPrincipalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $typeCarnet = CarnetType::cases();

        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return $profil === Profil::AdherantPrincipal;
        });

        $adherents = AdherentPrincipal::with(['user', 'carnet'])->paginate(10);

        return view('gerant.adherents.principal.index', compact('typeCarnet', 'allowedProfils', 'adherents'));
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
            'photoProfil' => 'required|image|mimes:jpeg,png,jpg|max:4048',
        ]);
        if ($request->hasFile('photoProfil')) {
            $photoPath = $request->file('photoProfil')->store('photoProfil', 'public');
            $validated['photoProfil'] = $photoPath;
        } else {
            return back()->withErrors(['photoProfil' => 'Le fichier n’a pas été détecté.'])->withInput();
        }

        //  Créer le User
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profil' => Profil::AdherantPrincipal->value, // Profil enum
        ]);

        //  Créer l’AdherentPrincipal
        $adherentPrincipal = AdherentPrincipal::create([
            'user_id' => $user->id,
            'date_entree' => now(),
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'telephone' => $validated['telephone'],
            'numCni' => $validated['numCni'],
            'photoProfil' => $validated['photoProfil'],
        ]);

        // === Génération du numéro de carnet ===
        $prefixe = '#POUT-';
        $annee = Carbon::now()->year;

        // Compter les carnets déjà créés dans cette année
        $nbCarnets = Carnet::whereYear('created_at', $annee)->count() + 1;

        // Formater l'incrément : 1 => "001", 12 => "012"
        $numero = str_pad($nbCarnets, 3, '0', STR_PAD_LEFT);

        $numero_carnet = $prefixe . $annee . '-' . $numero;

        //  Créer le Carnet lié
        $carnet = Carnet::create([
            'adherent_principal_id' => $adherentPrincipal->id,
            'numero_carnet' => $numero_carnet,
            'date_creation' => now(),
            'date_expiration' => now()->addYear(),
        ]);

        // === Construction du code_beneficiaire ===
        $prefixe = '07TH';          // Fixe
        $position = '02';           // Toujours "02"
        $idCarnet = '01';           // Toujours "01"
        // Génération automatique de la partie centrale via date + heure
        $now = Carbon::now(); // tu peux aussi utiliser now()
        $jour = $now->format('d');      // Ex: 04
        $mois = $now->format('m');      // Ex: 06
        $heure = $now->format('H');     // Ex: 14
        $minute = $now->format('i');    // Ex: 50
        $seconde = $now->format('s');   // Ex: 18
        // Optionnel : compteur global ou ID auto pour éviter doublon
        $globalId = str_pad(Adherent::count() + 1, 2, '0', STR_PAD_LEFT); // Ex: 46

        $partieVariable = $jour . $mois . $heure . $minute . $seconde . $globalId;
        // Ex : "040614501846"
        // Final
        $code_beneficiaire = "$prefixe$partieVariable $position $idCarnet";

        //  Ajouter comme AdherentSimple dans ce carnet
        Adherent::create([
            'user_id' => $user->id,
            'carnet_id' => $carnet->id,
            'date_entree' => now(),
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'],
            'code_beneficiaire' => $code_beneficiaire,
            'photoProfil' => $validated['photoProfil'],
        ]);

        return redirect()->back()->with('success', 'Compte Adherent Principal créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AdherentPrincipal $adherentPrincipal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdherentPrincipal $adherentPrincipal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdherentPrincipal $adherentPrincipal)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdherentPrincipal $adherentPrincipal)
    {
        //
    }
}
