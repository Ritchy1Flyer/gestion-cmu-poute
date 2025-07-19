<?php

namespace App\Livewire;


use App\Models\AttestationSoins;
use App\Models\Beneficiaire;
use App\Models\BonDePharmacie;
use App\Models\LettreDeGarantie;
use App\Models\StructuresSanitaire;
use Livewire\Component;
use App\Models\Document;
use App\Models\User;
use App\Enums\Prestations\TypeDocument;


class DocumentForm extends Component
{
    public $document = [
        'code_beneficiaire' => '',
        'typeDocument' => '',
        'niveauPrestation' => '',
        'typePriseEnCharge' => '',
        'date_emission' => '',
        'date_expiration' => '',
    ];

    // Informations récupérées automatiquement
    public $beneficiaireInfo = [
        'carnet_id' => '',
        'user_id' => '',
    ];

    // Champs pour la structure sanitaire
    public $structureSanitaire = [
        'typeStructure' => '',
        'nomStructure' => '',
        'adresse' => '',
        'date_soins' => '',
    ];

    public $dynamicFields = [];
    public $structures = [];
    public $beneficiaireFound = false;

    protected $rules = [
        'document.code_beneficiaire' => 'required',
        'document.typeDocument' => 'required',
        'structureSanitaire.typeStructure' => 'required',
        'structureSanitaire.nomStructure' => 'required',
        'structureSanitaire.adresse' => 'required',
        'dynamicFields.*.medicament' => 'required_if:document.typeDocument,' . TypeDocument::BON_DE_PHARMACIE->value,
        'dynamicFields.*.unite' => 'required_if:document.typeDocument,' . TypeDocument::BON_DE_PHARMACIE->value,
        'dynamicFields.*.montant' => 'required_if:document.typeDocument,' . TypeDocument::BON_DE_PHARMACIE->value . '|numeric',
        'dynamicFields.*.naturePrestation' => 'required_if:document.typeDocument,' . TypeDocument::ATTESTATION_DE_SOINS->value,
        'dynamicFields.*.montants' => 'required_if:document.typeDocument,' . TypeDocument::ATTESTATION_DE_SOINS->value . ',' . TypeDocument::LETTRE_DE_GARANTIE->value . '|numeric',
        'dynamicFields.*.acte_service_garantie' => 'required_if:document.typeDocument,' . TypeDocument::LETTRE_DE_GARANTIE->value,
    ];



    public function mount()
    {
        $this->structures = StructuresSanitaire::all();
    }

    // Récupération automatique des infos bénéficiaire
    public function updatedDocumentCodeBeneficiaire()
    {
        if (strlen($this->document['code_beneficiaire']) >= 3) {
            $this->searchBeneficiaire();
        } else {
            $this->resetBeneficiaireInfo();
        }
    }

    // Méthode spécifique pour écouter les changements du type de document
    public function updatedDocumentTypeDocument()
    {
        $this->resetDynamicFields();

        if (!empty($this->document['typeDocument'])) {
            $this->addField();
        }

        // Forcer le re-render du composant
        $this->render();
    }

    public function searchBeneficiaire()
    {
        $beneficiaire = Beneficiaire::where('code_beneficiaire', $this->document['code_beneficiaire'])->first();

        if ($beneficiaire) {
            $this->beneficiaireInfo = [
                'carnet_id' => $beneficiaire->carnet_id ?? 'Carnet non trouvé',
                'user_id' => $beneficiaire->user->id ?? null,
            ];
            $this->beneficiaireFound = true;
        } else {
            $this->resetBeneficiaireInfo();
        }
    }

    public function resetBeneficiaireInfo()
    {
        $this->beneficiaireInfo = [
            'carnet_id' => '',
            'user_id' => '',
        ];
        $this->beneficiaireFound = false;
    }

    public function resetDynamicFields()
    {
        $this->dynamicFields = [];
    }

    public function addField()
    {
        $defaultField = [];
        switch ($this->document['typeDocument']) {
            case TypeDocument::BON_DE_PHARMACIE->value:
                $defaultField = [
                    'medicament' => '',
                    'unite' => '',
                    'montant' => '',
                    'taux' => ''
                ];
                break;
            case TypeDocument::ATTESTATION_DE_SOINS->value:
                $defaultField = [
                    'naturePrestation' => '',
                    'montant' => '',
                    'partMs' => '',
                    'partBeneficiaire' => ''
                ];
                break;
            case TypeDocument::LETTRE_DE_GARANTIE->value:
                $defaultField = [
                    'acte_service_garantie' => '',
                    'date_garantie' => '',
                    'montant' => '',
                    'partMs' => '',
                    'partBeneficiaire' => ''
                ];
                break;
        }
        if (!empty($defaultField)) {
            $this->dynamicFields[] = $defaultField;
        }
    }


    public function removeField($index)
    {
        unset($this->dynamicFields[$index]);
        $this->dynamicFields = array_values($this->dynamicFields);
    }

    public function save()
    {
        $this->validate();

        if (!$this->beneficiaireFound) {
            session()->flash('error', 'Bénéficiaire non trouvé. Vérifiez le code bénéficiaire.');
            return;
        }

        // Créer d'abord la structure sanitaire
        $structure = StructuresSanitaire::create($this->structureSanitaire);

        // Préparer les données du document avec les IDs récupérés
        $documentData = array_merge($this->document, [
            'structure_sanitaire_id' => $structure->id,
            'user_id' => $this->beneficiaireInfo['user_id'],
            'carnet_id' => $this->beneficiaireInfo['carnet_id'],
        ]);

        // Créer le document
        $document = Document::create($documentData);

        // Créer les champs dynamiques selon le type
        foreach ($this->dynamicFields as $field) {
            $field['document_id'] = $document->id;

            switch ($this->document['typeDocument']) {
                case TypeDocument::BON_DE_PHARMACIE->value: // Correction: était 'bon_pharmacies'
                    BonDePharmacie::create($field);
                    break;
                case TypeDocument::ATTESTATION_DE_SOINS->value:
                    AttestationSoins::create($field);
                    break;
                case TypeDocument::LETTRE_DE_GARANTIE->value:
                    LettreDeGarantie::create($field);
                    break;
            }
        }

        session()->flash('success', 'Document créé avec succès!');
        $this->reset(['document', 'structureSanitaire', 'dynamicFields', 'beneficiaireInfo']);
        $this->beneficiaireFound = false;
        $this->mount();
    }

    public function render()
    {
        return view('livewire.document-form');
    }
}
