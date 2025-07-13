<?php

namespace App\Http\Controllers\Beneficiaire;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\AttestationSoins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeneficiaireDocumentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $beneficiaire = $user->beneficiaires->first();

        if (!$beneficiaire) {
            return redirect()->route('beneficiaire.dashboard')->with('error', 'Profil bénéficiaire non trouvé.');
        }

        $documents = Document::where('user_id', $beneficiaire->user_id)
            ->with(['structureSanitaire', 'carnet'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total' => Document::where('user_id', $beneficiaire->user_id)->count(),
            'actifs' => Document::where('user_id', $beneficiaire->user_id)->actifs()->count(),
            'expires' => Document::where('user_id', $beneficiaire->user_id)->expires()->count(),
        ];

        return view('beneficiaire.document.index', compact('documents', 'stats'));
    }

    public function show(Document $document)
    {
        $user = Auth::user();
        $beneficiaire = $user->beneficiaires->first();

        // Vérifier que le document appartient à l'utilisateur
        if ($document->user_id !== $beneficiaire->user_id) {
            abort(403, 'Accès non autorisé à ce document.');
        }

        $document->load(['structureSanitaire', 'carnet', 'attestations']);

        return view('beneficiaire.documents.show', compact('document'));
    }
}
