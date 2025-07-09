<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use App\Models\User;
use App\Notifications\PasswordResetProcessed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetRequestController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    /**
     * Affiche la liste des demandes de réinitialisation de mot de passe
     */
    public function index(Request $request)
    {
        $query = PasswordResetRequest::query()->with('user');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $requests = $query->orderBy('requested_at', 'desc')->paginate(15);

        return view('admin.password-requests.index', compact('requests'));
    }

    /**
     * Affiche les détails d'une demande
     */
    public function show(PasswordResetRequest $passwordRequest)
    {
        $passwordRequest->load('user', 'admin');
        return view('admin.password-requests.show', compact('passwordRequest'));
    }

    /**
     * Traite une demande de réinitialisation
     */
    public function process(Request $request, PasswordResetRequest $passwordRequest)
    {
        // Vérifier que la demande est en attente
        if ($passwordRequest->status !== 'pending') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $request->validate([
            'action' => 'required|in:process,reject',
        ]);

        if ($request->action === 'process') {
            // Générer un nouveau mot de passe
            $newPassword = Str::random(10);

            // Mettre à jour le mot de passe de l'utilisateur
            $user = User::find($passwordRequest->user_id);
            $user->update([
                'password' => Hash::make($newPassword),
            ]);

            // Mettre à jour le statut de la demande
            $passwordRequest->update([
                'status' => 'processed',
                'processed_at' => now(),
                'processed_by' => auth()->id(),
            ]);

            // Envoyer une notification à l'utilisateur
            $user->notify(new PasswordResetProcessed($user, $newPassword));

            return redirect()->route('admin.password-requests.index')
                ->with('success', 'Le mot de passe a été réinitialisé et envoyé à l\'utilisateur.');
        } else {
            // Rejeter la demande
            $passwordRequest->update([
                'status' => 'rejected',
                'processed_at' => now(),
                'processed_by' => auth()->id(),
            ]);

            return redirect()->route('admin.password-requests.index')
                ->with('success', 'La demande a été rejetée.');
        }
    }
}
