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

class DocumentEditForm extends Component
{
    public $documentId;
    public $originalDocument;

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

    public function mount($documentId)
    {
        $this->documentId = $documentId;
        $this->structures = StructuresSanitaire::all();
        $this->loadDocument();
    }

    public function loadDocument()
    {
        $this->originalDocument = Document::with(['structureSanitaire', 'user.beneficiaires'])
            ->findOrFail($this->documentId);

        // Charger les données du document
        $this->document = [
            'code_beneficiaire' => $this->originalDocument->code_beneficiaire ?? '',
            'typeDocument' => $this->originalDocument->typeDocument,
            'niveauPrestation' => $this->originalDocument->niveauPrestation ?? '',
            'typePriseEnCharge' => $this->originalDocument->typePriseEnCharge ?? '',
            'date_emission' => $this->originalDocument->date_emission ?? '',
            'date_expiration' => $this->originalDocument->date_expiration ?? '',
        ];

        // dd($this->document);

        // Charger les informations du bénéficiaire
        if ($this->originalDocument->user && $this->originalDocument->user->beneficiaires) {
            $this->beneficiaireInfo = [
                'carnet_id' => $this->originalDocument->carnet_id,
                'user_id' => $this->originalDocument->user_id,
            ];
            $this->beneficiaireFound = true;
        }

        // Charger les données de la structure sanitaire
        if ($this->originalDocument->structureSanitaire) {
            $this->structureSanitaire = [
                'typeStructure' => $this->originalDocument->structureSanitaire->typeStructure,
                'nomStructure' => $this->originalDocument->structureSanitaire->nomStructure,
                'adresse' => $this->originalDocument->structureSanitaire->adresse,
                'date_soins' => $this->originalDocument->structureSanitaire->date_soins ?? '',
            ];
        }

        // Charger les champs dynamiques
        $this->loadDynamicFields();
    }

    private function loadDynamicFields()
    {
        $this->dynamicFields = [];

        switch ($this->document['typeDocument']) {
            case TypeDocument::BON_DE_PHARMACIE->value:
                $fields = BonDePharmacie::where('document_id', $this->documentId)->get();
                foreach ($fields as $field) {
                    $this->dynamicFields[] = [
                        'id' => $field->id,
                        'medicament' => $field->medicament,
                        'unite' => $field->unite,
                        'montant' => $field->montant,
                    ];
                }
                break;

            case TypeDocument::ATTESTATION_DE_SOINS->value:
                $fields = AttestationSoins::where('document_id', $this->documentId)->get();
                foreach ($fields as $field) {
                    $this->dynamicFields[] = [
                        'id' => $field->id,
                        'naturePrestation' => $field->naturePrestation,
                        'montant' => $field->montant,
                        'partMs' => $field->partMs ?? '',
                        'partBeneficiaire' => $field->partBeneficiaire ?? '',
                    ];
                }
                break;

            case TypeDocument::LETTRE_DE_GARANTIE->value:
                $fields = LettreDeGarantie::where('document_id', $this->documentId)->get();
                foreach ($fields as $field) {
                    $this->dynamicFields[] = [
                        'id' => $field->id,
                        'acte_service_garantie' => $field->acte_service_garantie,
                        'date_garantie' => $field->date_garantie ?? '',
                        'montant' => $field->montant,
                        'partMs' => $field->partMs ?? '',
                        'partBeneficiaire' => $field->partBeneficiaire ?? '',
                    ];
                }
                break;
        }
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
        // En mode édition, on ne reset pas automatiquement les champs
        // L'utilisateur doit confirmer s'il veut changer le type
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
        // Si le champ a un ID, on le marque pour suppression
        if (isset($this->dynamicFields[$index]['id'])) {
            $this->deleteDynamicField($this->dynamicFields[$index]['id']);
        }

        unset($this->dynamicFields[$index]);
        $this->dynamicFields = array_values($this->dynamicFields);
    }

    private function deleteDynamicField($fieldId)
    {
        match ($this->document['typeDocument']) {
            TypeDocument::BON_DE_PHARMACIE->value => BonDePharmacie::find($fieldId)?->delete(),
            TypeDocument::ATTESTATION_DE_SOINS->value => AttestationSoins::find($fieldId)?->delete(),
            TypeDocument::LETTRE_DE_GARANTIE->value => LettreDeGarantie::find($fieldId)?->delete(),
            default => null,
        };
    }

    public function update()
    {
        $this->validate();

        if (!$this->beneficiaireFound) {
            session()->flash('error', 'Bénéficiaire non trouvé. Vérifiez le code bénéficiaire.');
            return;
        }

        try {
            // Mettre à jour la structure sanitaire
            $this->originalDocument->structureSanitaire->update($this->structureSanitaire);

            // Préparer les données du document avec les IDs récupérés
            $documentData = array_merge($this->document, [
                'user_id' => $this->beneficiaireInfo['user_id'],
                'carnet_id' => $this->beneficiaireInfo['carnet_id'],
            ]);

            // Mettre à jour le document
            $this->originalDocument->update($documentData);

            // Mettre à jour les champs dynamiques
            $this->updateDynamicFields();

            session()->flash('success', 'Document mis à jour avec succès!');

            return redirect()->route('gerant.prestation.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la mise à jour du document: ' . $e->getMessage());
        }
    }

    private function updateDynamicFields()
    {
        foreach ($this->dynamicFields as $field) {
            $fieldData = $field;
            unset($fieldData['id']); // Retirer l'ID des données à sauvegarder

            if (isset($field['id']) && $field['id']) {
                // Mettre à jour un champ existant
                match ($this->document['typeDocument']) {
                    TypeDocument::BON_DE_PHARMACIE->value => BonDePharmacie::find($field['id'])->update($fieldData),
                    TypeDocument::ATTESTATION_DE_SOINS->value => AttestationSoins::find($field['id'])->update($fieldData),
                    TypeDocument::LETTRE_DE_GARANTIE->value => LettreDeGarantie::find($field['id'])->update($fieldData),
                    default => null,
                };
            } else {
                // Créer un nouveau champ
                $fieldData['document_id'] = $this->documentId;
                match ($this->document['typeDocument']) {
                    TypeDocument::BON_DE_PHARMACIE->value => BonDePharmacie::create($fieldData),
                    TypeDocument::ATTESTATION_DE_SOINS->value => AttestationSoins::create($fieldData),
                    TypeDocument::LETTRE_DE_GARANTIE->value => LettreDeGarantie::create($fieldData),
                    default => null,
                };
            }
        }
    }

    public function render()
    {
        return view('livewire.document-edit-form');
    }
}
