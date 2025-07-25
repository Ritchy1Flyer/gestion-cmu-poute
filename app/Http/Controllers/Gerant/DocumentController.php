<?php

namespace App\Http\Controllers\Gerant;

use App\Enums\Prestations\NiveauPrestations;
use App\Enums\Prestations\TypeDocument;
use App\Enums\Prestations\TypePriseEnCharge;
use App\Http\Controllers\Controller;
use App\Models\AttestationSoins;
use App\Models\Beneficiaire;
use App\Models\BonDePharmacie;
use App\Models\Document;
use App\Models\LettreDeGarantie;
use App\Models\StructuresSanitaire;
use Illuminate\Http\Request;

class DocumentController extends Controller
{

    public function index()
    {
        return view('gerant.presations.index');
    }
    public function create()
    {
        return view('gerant.presations.create');
    }

    public function edit(Document $document)
    {
        return view('gerant.presations.edit', compact('document'));
    }




    public function show(Document $document)
    {
        $document->load('user.beneficiaires', 'structureSanitaire');

        if ($document->typeDocument === 'bon_pharmacie') {
            $document->load('bonPharmacies');
            $view = 'gerant.presations.documents.print-bon-pharmacie';
        } elseif ($document->typeDocument === 'attestation') {
            $document->load('attestations');
            $view = 'gerant.presations.documents.print-attestation';
        } elseif ($document->typeDocument === 'lettre_garantie') {
            $document->load('lettre_garantie');
            $view = 'gerant.presations.documents.print-lettre-garantie';
        } else {
            abort(404, 'Type de document inconnu');
        }

        return view($view, compact('document'));
    }

    public function rapports()
    {
        return view('gerant.rapport.index');
    }





    // public function store(Request $request)
    // {
    //     // Étape 1 : validation générale
    //     $validated = $request->validate([
    //         'carnet_id' => 'required|exists:carnets,id',
    //         'user_id' => 'required|exists:users,id',
    //         'typeDocument' => 'required|string',
    //         'date_emission' => 'required|date',
    //         'date_expiration' => 'required|date|after:date_emission',
    //         'typeStructure' => 'required|string',
    //         'nomStructure' => 'required|string',
    //         'adresse' => 'required|string',
    //         'date_soins' => 'required|date',
    //     ]);

    //     //dd($validated);

    //     // Étape 2 : créer la structure sanitaire
    //     $structure = StructuresSanitaire::create([
    //         'typeStructure' => $validated['typeStructure'],
    //         'nomStructure' => $validated['nomStructure'],
    //         'adresse' => $validated['adresse'],
    //         'date_soins' => now(),
    //     ]);

    //     // Étape 3 : récupérer le bénéficiaire
    //     $beneficiaire = Beneficiaire::where('user_id', $validated['user_id'])->first();
    //     if (!$beneficiaire) {
    //         return back()->withErrors(['user_id' => 'Aucun adhérent trouvé pour cet utilisateur.']);
    //     }

    //     // Étape 4 : sécuriser le type de document avec enum
    //     try {
    //         $typeDocument = TypeDocument::from($validated['typeDocument']);
    //     } catch (\ValueError $e) {
    //         return back()->with('error', 'Type de document invalide.');
    //     }

    //     // Étape 5 : créer le document principal
    //     $document = Document::create([
    //         'carnet_id' => $validated['carnet_id'],
    //         'user_id' => $beneficiaire->user_id,
    //         'code_beneficiaire' => $beneficiaire->code_beneficiaire,
    //         'structure_sanitaire_id' => $structure->id,
    //         'typeDocument' => $typeDocument->value,
    //         'niveauPrestation' => NiveauPrestations::PAQUET_DE_BASE->value,
    //         'typePriseEnCharge' => TypePriseEnCharge::PARTIELLE->value,
    //         'date_emission' => $validated['date_emission'],
    //         'date_expiration' => $validated['date_expiration'],
    //     ]);

    //     // Étape 6 : déléguée selon le type de document
    //     match ($typeDocument) {
    //         TypeDocument::LETTRE_DE_GARANTIE => $this->createLettreDeGarantie($request, $document),
    //         TypeDocument::ATTESTATION_DE_SOINS => $this->createAttestationSoins($request, $document),
    //         TypeDocument::BON_DE_PHARMACIE => $this->createBonDePharmacie($request, $document),
    //         default => null
    //     };

    //     return redirect()->back()->with('success', 'Document créé avec succès.');
    // }

    // protected function createLettreDeGarantie(Request $request, Document $document)
    // {
    //     $validated = $request->validate([
    //         'acte_service_garatie' => 'required|string',
    //         'date_garantie' => 'required|date',
    //         'partMs' => 'required|numeric',
    //         'partBeneficiaire' => 'required|numeric',
    //         'montan' => 'required|numeric'
    //     ]);

    //     LettreDeGarantie::create([
    //         ...$validated,
    //         'document_id' => $document->id,
    //     ]);
    // }

    // protected function createAttestationSoins(Request $request, Document $document)
    // {
    //     $validated = $request->validate([
    //         'naturePrestation' => 'required|string',
    //         'partMs' => 'required|numeric',
    //         'partBeneficiaire' => 'required|numeric',
    //         'montan' => 'required|numeric'
    //     ]);

    //     //dd($validated);

    //     AttestationSoins::create([
    //         ...$validated,
    //         'document_id' => $document->id,
    //     ]);
    // }

    // protected function createBonDePharmacie(Request $request, Document $document)
    // {
    //     $validated = $request->validate([
    //         'medicament' => 'required|string',
    //         'unite' => 'required|numeric',
    //         'montant' => 'required|numeric',
    //         'taux' => 'required|numeric',
    //     ]);

    //     BonDePharmacie::create([
    //         ...$validated,
    //         'document_id' => $document->id,
    //     ]);
    // }


}
