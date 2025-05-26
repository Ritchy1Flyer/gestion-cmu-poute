<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;



class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereNotIn('profil', [
            Profil::Default ->value,
            Profil::AdherantPrincipal->value,
            Profil::Eleve->value
        ])->paginate(10);

        

        // Récupérer tous les profils sauf ceux interdits
        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return !in_array($profil, [
                Profil::Default ,
                Profil::AdherantPrincipal,
                Profil::Eleve
            ]);
        });

        return view('admin.user', compact('users', 'allowedProfils'));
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
        $validated = $request->validate([
            'nom' => 'required|string|max:25',
            'prenom' => 'required|string|max:25',
            'email' => 'required|email|unique:users,email',
            'profil' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed'
        ]);



        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'profil' => $validated['profil'],
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->back()->with('success', 'Utilisateur créé avec succès');

    }



    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nom' => 'required|string|max:25',
            'prenom' => 'required|string|max:25',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6|confirmed',
            'profil' => 'required|string' 
        ]);

        

        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;
        $user->profil = $request->profil;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Utilisateur mis à jour avec succès.');

    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
    }


    public function search(Request $request)
    {
        $query = $request->get('query', '');

        $usersQuery = User::whereNotIn('profil', ['adherant', 'eleve']);

        if (!empty($query)) {
            $usersQuery->where(function ($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                    ->orWhere('prenom', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            });
        }

        $users = $usersQuery->get();

        return response()->json([
            'success' => true,
            'html' => view('admin.table', compact('users'))->render(),
            'count' => $users->count()
        ]);
    }
}
