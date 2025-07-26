<?php

namespace App\Http\Controllers\Gerant;

use App\Enums\CarnetType;
use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\Beneficiaire;
use App\Models\Carnet;
use App\Models\User;
use App\Notifications\EmailChangedVerification;
use App\Notifications\UserRegistered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GerantAdherantController extends Controller
{

    public function index()
    {

        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return $profil === Profil::Adherant;
        });

        return view('gerant.adherents.principal.index', compact(
            'allowedProfils'
        ));
    }



    public function create()
    {
        // Récupérer tous les profils sauf ceux interdits
        $typeCarnet = CarnetType::cases();
        return view('gerant.adherents.principal.components.create', compact('typeCarnet'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'date_naissance' => 'required|date|before:-21 years',
            'lieu_naissance' => 'required|string|max:30',
            'adresse' => 'required|string|max:100',
            'telephone' => 'required|string|max:20|unique:users,telephone',
            'numCni' => 'required|string|max:13|unique:adherents,numCni',
            'photoProfil' => 'nullable|image|mimes:jpeg,png,jpg|max:4048',
            'type_carnet' => 'required|in:' . implode(',', array_column(CarnetType::cases(), 'value')),
        ]);


        try {
            // Gestion de la photo
            $photoPath = null;
            if ($request->hasFile('photoProfil')) {
                $photoPath = $request->file('photoProfil')->store('photoProfil', 'public');
            }

            // Générer un mot de passe aléatoire
            $password = Str::random(12);

            // Correction: Utiliser la bonne valeur pour date_naissance
            $user = User::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'] ?? null,
                'profil' => Profil::Adherant,
                'telephone' => $validated['telephone'],
                'adresse' => $validated['adresse'],
                'date_naissance' => $validated['date_naissance'],
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]);


            // Création de l'adhérent principal
            $adherent = Adherent::create([
                'user_id' => $user->id,
                'date_entree' => now(),
                'lieu_naissance' => $validated['lieu_naissance'],
                'telephone' => $validated['telephone'],
                'numCni' => $validated['numCni'],
                'photoProfil' => $photoPath,
            ]);

            // Génération du numéro de carnet
            $prefixe = '#CMU-';
            $annee = Carbon::now()->year;
            $nbCarnets = Carnet::whereYear('created_at', $annee)->count() + 1;
            $numero = str_pad($nbCarnets, 3, '0', STR_PAD_LEFT);
            $numero_carnet = $prefixe . $annee . '-' . $numero;

            // Création du carnet
            $carnet = Carnet::create([
                'adherent_id' => $adherent->id,
                'numero_carnet' => $numero_carnet,
                'type_carnet' => $validated['type_carnet'],
                'date_creation' => now(),
                'date_expiration' => now()->addYear(),
            ]);

            // Génération du code bénéficiaire
            $prefixe = '07TH';
            $position = '02';
            $idCarnet = '01';
            $now = Carbon::now();
            $jour = $now->format('d');
            $mois = $now->format('m');
            $heure = $now->format('H');
            $minute = $now->format('i');
            $seconde = $now->format('s');
            $globalId = str_pad(Beneficiaire::count() + 1, 2, '0', STR_PAD_LEFT);
            $partieVariable = $jour . $mois . $heure . $minute . $seconde . $globalId;
            $code_beneficiaire = "$prefixe$partieVariable $position $idCarnet";

            // Création du bénéficiaire
            Beneficiaire::create([
                'user_id' => $user->id,
                'carnet_id' => $carnet->id,
                'date_entree' => now(),
                'lieu_naissance' => $validated['lieu_naissance'],
                'code_beneficiaire' => $code_beneficiaire,
                'photoProfil' => $photoPath,
            ]);

            // Envoi de la notification
            if (!empty($user->email)) {
                $user->notify(new UserRegistered($user, $password));
            }

            return redirect()->back()->with('success', 'Compte Adhérent Principal créé avec succès!');
        } catch (\Exception $e) {
            // Log de l'erreur pour le débogage
            \Log::error('Erreur lors de la création de l\'adhérent: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de l\'adhérent. Veuillez réessayer.');
        }
    }


    public function show($id)
    {
        // Récupère l'adhérent avec toutes les relations nécessaires
        // 'user': pour les informations personnelles (nom, prénom, email, etc.)
        // 'carnet': pour les détails du carnet (numéro, type, dates)
        // 'beneficiaires': pour le code bénéficiaire (car il est lié au bénéficiaire)
        // 'cotisations': pour l'historique des cotisations, triées par date de paiement descendante
        $adherent = Adherent::with([
            'user',
            'carnet',
            'beneficiaire.cotisations' => function ($query) {
                $query->orderBy('date_paiement', 'desc');
            }
        ])->findOrFail($id); // findOrFail lancera une 404 si l'adhérent n'est pas trouvé
        // dd($adherent);
        // Passe l'objet $adherent à la vue 'adherents.show'
        return view('gerant.adherents.principal.components.show', compact('adherent'));
    }


    public function edit($id)
    {
        $adherent = Adherent::with(['user', 'carnet', 'beneficiaire'])->findOrFail($id);
        $typeCarnet = CarnetType::cases();

        // dd($adherent);

        return view('gerant.adherents.principal.components.edit', compact('adherent', 'typeCarnet'));
    }


    public function update(Request $request, $id)
    {
        $adherent = Adherent::with(['user', 'carnet', 'beneficiaire'])->findOrFail($id);

        // Stocker l'e-mail original de l'utilisateur avant la validation et la mise à jour
        $originalEmail = $adherent->user->email;

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $adherent->user->id,
            'date_naissance' => 'required|date|before:-21 years',
            'lieu_naissance' => 'required|string|max:30',
            'adresse' => 'required|string|max:100',
            'telephone' => 'required|string|max:20|unique:users,telephone,' . $adherent->user->id,
            'photoProfil' => 'nullable|image|mimes:jpeg,png,jpg|max:4048',
            'type_carnet' => 'required|in:' . implode(',', array_column(CarnetType::cases(), 'value')),
        ]);

        try {
            // Gestion de la photo
            $photoPath = $adherent->photoProfil;
            if ($request->hasFile('photoProfil')) {
                // Supprimer l'ancienne photo si elle existe
                if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                    Storage::disk('public')->delete($photoPath);
                }
                $photoPath = $request->file('photoProfil')->store('photoProfil', 'public');
            }

            // Mise à jour de l'utilisateur
            $adherent->user->update([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                'telephone' => $validated['telephone'],
                'adresse' => $validated['adresse'],
                'date_naissance' => $validated['date_naissance'],
                // Réinitialiser la vérification email si l'email a changé
                'email_verified_at' => $originalEmail !== $validated['email'] ? null : $adherent->user->email_verified_at,
            ]);

            // Mise à jour de l'adhérent
            $adherent->update([
                'lieu_naissance' => $validated['lieu_naissance'],
                'photoProfil' => $photoPath,
            ]);

            // Mise à jour du carnet si nécessaire
            if ($adherent->carnet && $adherent->carnet->type_carnet !== $validated['type_carnet']) {
                $adherent->carnet->update(['type_carnet' => $validated['type_carnet']]);
            }

            // Mise à jour du bénéficiaire
            $beneficiaire = $adherent->beneficiaire->first();
            if ($beneficiaire) {
                $beneficiaire->update([
                    'lieu_naissance' => $validated['lieu_naissance'],
                    'photoProfil' => $photoPath,
                ]);
            }

            // Vérifier si l'e-mail a été modifié et envoyer la nouvelle notification
            if ($originalEmail !== $validated['email']) {
                $adherent->user->notify(new EmailChangedVerification());
            }

            return redirect()->route('gerant.adherants.show', $adherent->id)->with('success', 'Informations de l\'adhérent mises à jour avec succès!');
        } catch (\Exception $e) {
            // Log de l'erreur pour le débogage
            Log::error('Erreur lors de la mise à jour de l\'adhérent: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Une erreur est survenue lors de la mise à jour. Veuillez réessayer.');
        }
    }

    public function destroy(Adherent $adherent) // Adherent ici fait référence à votre modèle Beneficiaire
    {
        try {
            // Vérifier si l'adhérent (Beneficiaire) a des cotisations
            if ($adherent->cotisations()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer cet adhérent car il a des cotisations enregistrées.'
                ], 409); // 409 Conflict est un code de statut approprié
            }

            // Si aucune cotisation n'existe, procéder à la suppression
            // Supprimer l'utilisateur associé en premier
            $adherent->user->delete();

            // Ensuite, supprimer l'adhérent (Beneficiaire) lui-même
            $adherent->delete();

            return response()->json([
                'success' => true,
                'message' => 'Adhérent supprimé avec succès!'
            ]);
        } catch (\Exception $e) {
            // Log de l'erreur pour le débogage
            \Log::error('Erreur lors de la suppression de l\'adhérent: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression.'
            ], 500); // 500 Internal Server Error pour les erreurs inattendues
        }
    }



    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:adherent_principals,id'
        ]);

        $count = 0;

        switch ($validated['action']) {
            case 'activate':
                $count = User::whereIn('id', function ($query) use ($validated) {
                    $query->select('user_id')
                        ->from('adherent_principals')
                        ->whereIn('id', $validated['ids']);
                })->update(['email_verified_at' => now()]);
                break;

            case 'deactivate':
                $count = User::whereIn('id', function ($query) use ($validated) {
                    $query->select('user_id')
                        ->from('adherent_principals')
                        ->whereIn('id', $validated['ids']);
                })->update(['email_verified_at' => null]);
                break;

            case 'delete':
                $adherents = Beneficiaire::whereIn('id', $validated['ids'])->get();
                foreach ($adherents as $adherent) {
                    $adherent->user->delete();
                    $adherent->delete();
                    $count++;
                }
                break;
        }

        return response()->json([
            'success' => true,
            'message' => "Action effectuée sur {$count} adhérent(s)",
            'count' => $count
        ]);
    }

    /**
     * Export des données
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $filename = 'adherents_' . now()->format('Y-m-d_H-i-s') . '.' . $format;

        // Logique d'export selon le format
        // À implémenter selon vos besoins

        return response()->json([
            'success' => true,
            'message' => 'Export en cours...',
            'filename' => $filename
        ]);
    }
}
