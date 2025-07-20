<?php

namespace App\Http\Controllers\Beneficiaire;

use App\Enums\Prestations\TypeDocument;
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
            return redirect()->route('login.show')->with('error', 'Profil bénéficiaire non trouvé.');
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

    // public function show(Document $document)
    // {
    //     $user = Auth::user();
    //     $beneficiaire = $user->beneficiaires->first();

    //     // Vérifier que le document appartient à l'utilisateur
    //     if ($document->user_id !== $beneficiaire->user_id) {
    //         abort(403, 'Accès non autorisé à ce document.');
    //     }

    //     $document->load(['structureSanitaire', 'carnet', 'attestations']);

    //     return view('beneficiaire.documents.show', compact('document'));
    // }

    public function show(Document $document)
    {
        $document->load('user.beneficiaires', 'structureSanitaire');

        if ($document->typeDocument === TypeDocument::BON_DE_PHARMACIE->value) {
            $document->load('bonPharmacies');
            $view = 'gerant.presations.documents.print-bon-pharmacie';
        } elseif ($document->typeDocument === TypeDocument::ATTESTATION_DE_SOINS->value) {
            $document->load('attestations');
            $view = 'gerant.presations.documents.print-attestation';
        } elseif ($document->typeDocument === TypeDocument::LETTRE_DE_GARANTIE->value) {
            $document->load('lettre_garantie');
            $view = 'gerant.presations.documents.print-lettre-garantie';
        } else {
            abort(404, 'Type de document inconnu');
        }

        return view($view, compact('document'));
    }
}
