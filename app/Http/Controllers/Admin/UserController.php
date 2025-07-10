<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\UserRegistered;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;




class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $query = User::query();

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('profil')) {
            $query->where('profil', $request->profil);
        }

        if ($request->filled('status')) {
            if ($request->status === 'verified') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        $profils = array_filter(Profil::cases(), function ($profil) {
            return !in_array($profil, [Profil::Adherant, Profil::Default]);
        });

        // $users = $query->whereNotIn('profil', [
        //     Profil::Default->value,
        //     Profil::Adherant->value,
        //     Profil::Eleve->value
        // ])->orderBy('created_at', 'desc')->paginate(10);
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users.index', compact('users', 'profils'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Récupérer tous les profils sauf ceux interdits
        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return !in_array($profil, [
                Profil::Default,
                Profil::Adherant,
                Profil::Eleve
            ]);
        });
        return view('admin.users.create', compact('allowedProfils'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:25',
            'prenom' => 'required|string|max:25',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
            'profil' => 'required|string|max:15',
        ]);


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

        // Envoyer la notification
        $user->notify(new UserRegistered($user, $password));

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès. Un email avec les identifiants a été envoyé.');
    }

    public function show(User $user)
    {

        return view('admin.users.show', compact('user'));
    }



    public function edit(User $user)
    {
        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return !in_array($profil, [
                Profil::Default,
                Profil::Adherant,
                Profil::Eleve
            ]);
        });
        return view('admin.users.edit', compact('user', 'allowedProfils'));
    }



    public function update(Request $request, User $user)
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:25'],
            'prenom' => ['required', 'string', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string', 'max:500'],
            'date_naissance' => ['nullable', 'date'],
            'profil' => 'required|in:' . implode(',', array_column(Profil::cases(), 'value')),
            'email_verified' => ['boolean'],
        ]);

        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'profil' => $request->profil,
            'date_naissance' => $request->date_naissance,
            'email_verified_at' => $request->email_verified ? now() : null,
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            // Empêcher la suppression de son propre compte
            if ($user->id === auth()->id()) {
                return redirect()->route('admin.users.index')
                    ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            }

            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', 'Utilisateur supprimé avec succès.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la suppression de l\'utilisateur: ' . $e->getMessage());

            return redirect()->route('admin.users.index')
                ->with('error', 'Erreur lors de la suppression de l\'utilisateur.');
        }
    }

    public function verify(User $user)
    {
        $user->update([
            'email_verified_at' => now()
        ]);

        return response()->json(['success' => true]);
    }
}
