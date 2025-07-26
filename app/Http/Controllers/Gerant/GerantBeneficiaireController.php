<?php

namespace App\Http\Controllers\Gerant;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beneficiaire;
use App\Models\User;
use App\Models\Carnet;
use App\Notifications\UserRegistered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class GerantBeneficiaireController extends Controller
{
    // Constante pour la limite de bénéficiaires par carnet
    const LIMITE_BENEFICIAIRES_PAR_CARNET = 18;

    public function index()
    {
        return view('gerant.adherents.beneficiaires.index');
    }

    /**
     * Méthode pour obtenir des informations détaillées sur l'état du carnet
     */
    private function getMessageEtatCarnet($carnetId)
    {
        $nombreBeneficiaires = Beneficiaire::where('carnet_id', $carnetId)->count();
        $carnet = Carnet::find($carnetId);
        $nomCarnet = $carnet ? ($carnet->nom ?? "Carnet {$carnet->numero_carnet}") : "Ce carnet";

        if ($nombreBeneficiaires >= self::LIMITE_BENEFICIAIRES_PAR_CARNET) {
            return [
                'type' => 'error',
                'message' => " {$nomCarnet} a atteint sa limite maximale de " . self::LIMITE_BENEFICIAIRES_PAR_CARNET .
                    " bénéficiaires. Impossible d'ajouter un nouveau bénéficiaire. " .
                    "Veuillez sélectionner un autre carnet ou créer un nouveau carnet."
            ];
        }

        $placesRestantes = self::LIMITE_BENEFICIAIRES_PAR_CARNET - $nombreBeneficiaires;

        if ($placesRestantes <= 3) {
            return [
                'type' => 'warning',
                'message' => "Attention : {$nomCarnet} approche de sa limite. " .
                    "Il ne reste que {$placesRestantes} place(s) disponible(s)."
            ];
        }

        return [
            'type' => 'info',
            'message' => "{$nomCarnet} : {$nombreBeneficiaires}/{" . self::LIMITE_BENEFICIAIRES_PAR_CARNET . "} bénéficiaires. " .
                "{$placesRestantes} place(s) disponible(s)."
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'carnet_id' => 'required|exists:carnets,id',
            'nom' => 'required|string|max:20',
            'prenom' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:30',
            'adresse' => 'required|string|max:200',
            'telephone' => 'nullable|string|max:20',
            'photoProfil' => 'required|image|mimes:jpeg,png,jpg|max:4048',
        ]);

        // Vérification de la limite de bénéficiaires pour ce carnet
        $etatCarnet = $this->getMessageEtatCarnet($validated['carnet_id']);

        if ($etatCarnet['type'] === 'error') {
            return back()->with('error', $etatCarnet['message'])->withInput();
        }

        // Afficher un avertissement si le carnet est presque plein
        if ($etatCarnet['type'] === 'warning') {
            session()->flash('info', $etatCarnet['message']);
        }

        // Vérification optionnelle : obtenir les informations du carnet pour le message
        $carnet = Carnet::find($validated['carnet_id']);
        $placesRestantes = self::LIMITE_BENEFICIAIRES_PAR_CARNET - Beneficiaire::where('carnet_id', $validated['carnet_id'])->count();

        $validated['photoProfil'] = $request->file('photoProfil')->store('photoProfil', 'public');

        // Utilisation d'une transaction pour garantir la cohérence
        DB::transaction(function () use ($validated, &$user, &$beneficiaire) {
            // Générer un mot de passe aléatoire
            $password = Str::random(12);

            $user = User::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                'profil' => Profil::Default,
                'telephone' => $validated['telephone'] ?? null,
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

            // Compteur global pour éviter les doublons
            $globalId = str_pad(Beneficiaire::count() + 1, 2, '0', STR_PAD_LEFT);
            $partieVariable = $jour . $mois . $heure . $minute . $seconde . $globalId;

            // Code final
            $code_beneficiaire = "$prefixe$partieVariable $position $idCarnet";

            $beneficiaire = Beneficiaire::create([
                'user_id' => $user->id,
                'carnet_id' => $validated['carnet_id'],
                'date_entree' => now(),
                'lieu_naissance' => $validated['lieu_naissance'],
                'code_beneficiaire' => $code_beneficiaire,
                'photoProfil' => $validated['photoProfil'],
            ]);

            // Envoyer la notification
            $user->notify(new UserRegistered($user, $password));
        });

        // Message de succès avec information sur les places restantes
        $placesRestantesApres = $placesRestantes - 1;
        $messageSuccess = "Bénéficiaire créé avec succès! ";

        if ($placesRestantesApres > 0) {
            $messageSuccess .= "Il reste {$placesRestantesApres} place(s) disponible(s) dans ce carnet.";
        } else {
            $messageSuccess .= "Ce carnet a maintenant atteint sa limite maximale de " . self::LIMITE_BENEFICIAIRES_PAR_CARNET . " bénéficiaires.";
        }

        return redirect()->back()->with('success', $messageSuccess);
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

    /**
     * Méthode pour obtenir les statistiques d'un carnet
     */
    public function getStatistiquesCarnet($carnetId)
    {
        $nombreBeneficiaires = Beneficiaire::where('carnet_id', $carnetId)->count();
        $placesRestantes = self::LIMITE_BENEFICIAIRES_PAR_CARNET - $nombreBeneficiaires;

        return [
            'nombre_beneficiaires' => $nombreBeneficiaires,
            'limite_maximale' => self::LIMITE_BENEFICIAIRES_PAR_CARNET,
            'places_restantes' => max(0, $placesRestantes),
            'est_plein' => $nombreBeneficiaires >= self::LIMITE_BENEFICIAIRES_PAR_CARNET,
            'pourcentage_remplissage' => round(($nombreBeneficiaires / self::LIMITE_BENEFICIAIRES_PAR_CARNET) * 100, 2)
        ];
    }

    /**
     * Méthode pour vérifier si un carnet peut accepter de nouveaux bénéficiaires
     */
    public function peutAccepterNouveauBeneficiaire($carnetId)
    {
        $nombreBeneficiaires = Beneficiaire::where('carnet_id', $carnetId)->count();
        return $nombreBeneficiaires < self::LIMITE_BENEFICIAIRES_PAR_CARNET;
    }

    /**
     * API endpoint pour obtenir les informations d'un carnet via AJAX
     */
    public function getInfoCarnet(Request $request)
    {
        $carnetId = $request->get('carnet_id');

        if (!$carnetId) {
            return response()->json(['error' => 'ID du carnet requis'], 400);
        }

        $stats = $this->getStatistiquesCarnet($carnetId);
        $carnet = Carnet::find($carnetId);

        return response()->json([
            'carnet' => $carnet,
            'statistiques' => $stats
        ]);
    }
}
