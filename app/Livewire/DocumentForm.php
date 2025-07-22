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
use Livewire\Attributes\On;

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

    protected function rules()
    {
        $rules = [
            'document.code_beneficiaire' => 'required',
            'document.typeDocument' => 'required',
            'structureSanitaire.typeStructure' => 'required',
            'structureSanitaire.nomStructure' => 'required',
            'structureSanitaire.adresse' => 'required',
        ];

        // Règles dynamiques selon le type de document
        if ($this->document['typeDocument'] === TypeDocument::BON_DE_PHARMACIE->value) {
            $rules['dynamicFields.*.medicament'] = 'required';
            $rules['dynamicFields.*.unite'] = 'required';
            $rules['dynamicFields.*.montant'] = 'required|numeric|min:0';
        } elseif ($this->document['typeDocument'] === TypeDocument::ATTESTATION_DE_SOINS->value) {
            $rules['dynamicFields.*.naturePrestation'] = 'required';
            $rules['dynamicFields.*.montant'] = 'required|numeric|min:0';
        } elseif ($this->document['typeDocument'] === TypeDocument::LETTRE_DE_GARANTIE->value) {
            $rules['dynamicFields.*.acte_service_garantie'] = 'required';
            $rules['dynamicFields.*.montant'] = 'required|numeric|min:0';
        }

        return $rules;
    }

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

    // Méthode pour écouter les changements du type de document
    public function updatedDocumentTypeDocument()
    {
        $this->resetDynamicFields();

        if (!empty($this->document['typeDocument'])) {
            $this->addField();
        }

        // Dispatch un événement pour forcer le re-rendering
        $this->dispatch('document-type-changed', $this->document['typeDocument']);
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
        $defaultField = $this->getDefaultFieldStructure();

        if (!empty($defaultField)) {
            $this->dynamicFields[] = $defaultField;
        }
    }

    private function getDefaultFieldStructure()
    {
        return match ($this->document['typeDocument']) {
            TypeDocument::BON_DE_PHARMACIE->value => [
                'medicament' => '',
                'unite' => '',
                'montant' => '',
            ],
            TypeDocument::ATTESTATION_DE_SOINS->value => [
                'naturePrestation' => '',
                'montant' => '',
                'partMs' => '',
                'partBeneficiaire' => '',
            ],
            TypeDocument::LETTRE_DE_GARANTIE->value => [
                'acte_service_garantie' => '',
                'date_garantie' => '',
                'montant' => '',
                'partMs' => '',
                'partBeneficiaire' => '',
            ],
            default => [],
        };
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

        try {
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
            $this->createDynamicFields($document->id);

            session()->flash('success', 'Document créé avec succès!');
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la création du document: ' . $e->getMessage());
        }
    }

    private function createDynamicFields($documentId)
    {
        foreach ($this->dynamicFields as $field) {
            $field['document_id'] = $documentId;

            match ($this->document['typeDocument']) {
                TypeDocument::BON_DE_PHARMACIE->value => BonDePharmacie::create($field),
                TypeDocument::ATTESTATION_DE_SOINS->value => AttestationSoins::create($field),
                TypeDocument::LETTRE_DE_GARANTIE->value => LettreDeGarantie::create($field),
                default => null,
            };
        }
    }

    private function resetForm()
    {
        $this->reset(['document', 'structureSanitaire', 'dynamicFields', 'beneficiaireInfo']);
        $this->beneficiaireFound = false;
        $this->mount();
    }

    public function render()
    {
        return view('livewire.document-form');
    }
}
