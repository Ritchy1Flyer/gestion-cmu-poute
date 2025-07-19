<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Les identifiants sont incorrects.',
            ])->onlyInput('email');
        }
        $request->session()->regenerate();

        $user = Auth::user();

        return match ($user->profil) {
            Profil::Admin => redirect()->route('admin.dashboard'),
            Profil::Gerant => redirect()->route('gerant.dashboard'),
            Profil::President => redirect()->route('dashboard'),
            Profil::Eleve => redirect()->route('dashboard'),
            Profil::Adherant => redirect()->route('accueil.beneficiaire'),
            default => redirect()->route('accueil.beneficiaire'),
        };
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login.show');
    }
}
