<?php

namespace App\Http\Controllers\Gerant;

use App\Enums\Prestations\NiveauPrestations;
use \App\Enums\Prestations\TypeDocument;
use App\Enums\Prestations\TypePriseEnCharge;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\LettreDeGarantie;
use App\Models\AttestationSoins;
use App\Models\Beneficiaire;
use App\Models\BonDePharmacie;
use App\Models\StructuresSanitaire;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function create()
    {
        // Logic to display the form for creating a new document
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'carnet_id' => 'required|exists:carnets,id',
            'user_id' => 'required|exists:users,id',
            'typeDocument' => 'required|string',
            'date_emission' => 'required|date',
            'date_expiration' => 'required|date|after:date_emission',
            'typeStructure' => 'required|string',
            'nomStructure' => 'required|string',
            'adresse' => 'required|string',
            'date_soins' => 'required|date',
        ]);

        // dd($validatedData);

        $structure = StructuresSanitaire::create([
            'typeStructure' => $validatedData['typeStructure'],
            'nomStructure' => $validatedData['nomStructure'],
            'adresse' => $validatedData['adresse'],
            'date_soins' => now(),
        ]);

        $beneficiaire = Beneficiaire::where('user_id', $validatedData['user_id'])->first();

        if (!$beneficiaire) {
            return back()->withErrors(['user_id' => 'Aucun adhérent trouvé pour cet utilisateur.']);
        }

        //$document = Document::create($validatedData);

        $document = Document::create([
            'carnet_id' => $validatedData['carnet_id'],
            'user_id' => $beneficiaire->user_id,
            'code_beneficiaire' => $beneficiaire->code_beneficiaire,
            'structure_sanitaire_id' => $structure->id,
            'niveauPrestation' => NiveauPrestations::PAQUET_DE_BASE->value,
            'typePriseEnCharge' => TypePriseEnCharge::PARTIELLE->value,
            'date_emission' => $validatedData['date_emission'],
            'date_expiration' => $validatedData['date_expiration'],
        ]);
        dd($validatedData);
        try {
            $typeDocument = TypeDocument::from($request->typeDocument);
        } catch (\ValueError $e) {
            return redirect()->back()->with('error', 'Type de documents Selectionner invalide ');
        }

        switch ($typeDocument) {
            case TypeDocument::LETTRE_DE_GARANTIE:
                $this->createLettreDeGarantie($request, $document);
                break;
            case TypeDocument::ATTESTATION_DE_SOINS:
                $this->createAttestationSoins($request, $document);
                break;
            case TypeDocument::BON_DE_PHARMACIE:
                $this->createBonDePharmacie($request, $document);
                break;
        }


        return redirect()->back()->with('success', 'Document created successfully.');
    }

    protected function createLettreDeGarantie(Request $request, Document $document)
    {
        $validatedData = $request->validate([
            'acte_service_garatie' => 'required|string',
            'date_garantie' => 'required|date',
        ]);

        $validatedData['document_id'] = $document->id;
        dd($validatedData);
        LettreDeGarantie::create($validatedData);
    }

    protected function createAttestationSoins(Request $request, Document $document)
    {
        $validatedData = $request->validate([
            'naturePrestation' => 'required|string',
            'partMs' => 'required|numeric',
            'partBeneficiaire' => 'required|numeric',
        ]);

        $validatedData['document_id'] = $document->id;
        dd($validatedData);
        AttestationSoins::create($validatedData);
    }

    protected function createBonDePharmacie(Request $request, Document $document)
    {
        $validatedData = $request->validate([
            'medicament' => 'required|string',
            'unite' => 'required|numeric',
            'montant' => 'required|numeric',
            'taux' => 'required|numeric',
        ]);

        $validatedData['document_id'] = $document->id;
        BonDePharmacie::create($validatedData);
    }
}
