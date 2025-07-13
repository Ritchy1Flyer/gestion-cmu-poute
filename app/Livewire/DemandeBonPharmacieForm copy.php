<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Medicaments;
use App\Models\Beneficiaire;
use App\Models\DemandeBonPharmacie;
use App\Models\LigneDemandeBonPharmacie;
use App\Enums\DemandeBonPharmacieStatus;
use App\Enums\LigneDemandeBonPharmacieStatus;
use App\Notifications\NewDemandeBonPharmacie;
use App\Notifications\DemandeBonPharmacieUpdated; // Bien que non utilisé dans ce formulaire, il est utile pour le workflow
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // Pour Str::slug

class DemandeBonPharmacieForm extends Component
{
    use WithFileUploads;

    public $search = '';
    public $selectedCategory = '';
    public $selectedMedications = [];
    public $quantities = [];
    public $medical_reason = '';
    public $doctor_name = '';
    public $prescription_file;
    public $totalItems = 0;
    public $totalPrice = 0;

    protected $rules = [
        'medical_reason' => 'required|string|max:1000',
        'doctor_name' => 'nullable|string|max:255',
        'prescription_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'selectedMedications' => 'required|array|min:1',
    ];

    protected $messages = [
        'medical_reason.required' => 'La raison médicale est obligatoire.',
        'selectedMedications.required' => 'Vous devez sélectionner au moins un médicament.',
        'selectedMedications.min' => 'Vous devez sélectionner au moins un médicament.',
    ];

    public function mount()
    {
        $this->calculateTotals();
    }

    public function toggleMedication($medicationId)
    {
        if (in_array($medicationId, $this->selectedMedications)) {
            $this->selectedMedications = array_diff($this->selectedMedications, [$medicationId]);
            unset($this->quantities[$medicationId]);
        } else {
            $this->selectedMedications[] = $medicationId;
            $this->quantities[$medicationId] = 1;
        }
        $this->calculateTotals();
        $this->dispatch('prevent-accordion-close');
    }

    public function calculateTotals()
    {
        $this->totalItems = 0;
        $this->totalPrice = 0;
        foreach ($this->selectedMedications as $medicationId) {
            $medication = Medicaments::find($medicationId);
            if ($medication) {
                $quantity = $this->quantities[$medicationId] ?? 1;
                $this->totalItems += $quantity;
                $this->totalPrice += $medication->prix_maj * $quantity;
            }
        }
    }

    public function submit()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $requestNumber = 'REQ-' . date('Y') . '-' . str_pad(
                DemandeBonPharmacie::whereYear('created_at', date('Y'))->count() + 1,
                6,
                '0',
                STR_PAD_LEFT
            );

            $pharmacyRequest = DemandeBonPharmacie::create([
                'beneficiaire_id' => auth()->user()->beneficiaires->first()->id, // Récupérer l'ID du premier bénéficiaire associé à l'utilisateur
                'request_number' => $requestNumber,
                'status' => 'pending',
                'medical_reason' => $this->medical_reason,
                'doctor_name' => $this->doctor_name,
                'estimated_amount' => $this->totalPrice,
            ]);

            if ($this->prescription_file) {
                $path = $this->prescription_file->store('prescriptions', 'public');
                $pharmacyRequest->update(['prescription_file_path' => $path]);
            }

            foreach ($this->selectedMedications as $medicationId) {
                $medication = Medicaments::find($medicationId);
                if ($medication) {
                    $quantity = $this->quantities[$medicationId] ?? 1;
                    LigneDemandeBonPharmacie::create([
                        'demande_bon_pharmacie_id' => $pharmacyRequest->id,
                        'medicament_id' => $medicationId,
                        'quantite_demandee' => $quantity,
                        'prix_unitaire_au_moment_demande' => $medication->prix_maj,
                        'status' => 'pending',
                    ]);
                }
            }
            DB::commit();
            session()->flash('success', 'Demande créée avec succès. Numéro: ' . $requestNumber);
            return redirect()->route('pharmacy-requests-users.show', $pharmacyRequest);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $medications = Medicaments::where('is_available', true)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nom_commercial', 'like', '%' . $this->search . '%')
                        ->orWhere('dci_principe_actif', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('classe_therapeutique')
            ->orderBy('nom_commercial')
            ->get()
            ->groupBy('classe_therapeutique');

        $selectedMedicationsDetails = [];
        foreach ($this->selectedMedications as $medicationId) {
            $medication = Medicaments::find($medicationId);
            if ($medication) {
                $selectedMedicationsDetails[] = [
                    'medication' => $medication,
                    'quantity' => $this->quantities[$medicationId] ?? 1,
                    'subtotal' => $medication->prix_maj * ($this->quantities[$medicationId] ?? 1)
                ];
            }
        }

        return view('livewire.demande-bon-pharmacie-form', [
            'medications' => $medications,
            'selectedMedicationsDetails' => $selectedMedicationsDetails,
        ]);
    }
}
