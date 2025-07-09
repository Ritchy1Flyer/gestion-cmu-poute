<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use App\Models\User;
use App\Notifications\AdminPasswordResetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    /**
     * Affiche le formulaire de demande de réinitialisation de mot de passe
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Traite la demande de réinitialisation de mot de passe
     */
    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.exists' => 'Aucun compte n\'est associé à cette adresse email.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Récupérer l'utilisateur
        $user = User::where('email', $request->email)->first();

        // Créer une demande de réinitialisation
        $resetRequest = PasswordResetRequest::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        // Notifier tous les administrateurs
        $admins = User::where('profil', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new AdminPasswordResetRequest($resetRequest));
        }

        return back()->with('status', 'Votre demande de réinitialisation de mot de passe a été envoyée. Un administrateur va traiter votre demande dans les plus brefs délais.');
    }
}
