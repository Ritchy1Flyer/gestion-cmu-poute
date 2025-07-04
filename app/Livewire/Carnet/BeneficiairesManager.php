<?php

namespace App\Http\Livewire\Carnet;

use App\Models\Adherent;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class BeneficiairesManager extends Component
{
    use WithPagination, WithFileUploads;

    // Propriétés du carnet
    public $carnet;
    public $carnetId;

    // Propriétés de recherche et filtrage
    public $search = '';
    public $statusFilter = 'all';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;

    // Propriétés pour les actions en lot
    public $selectedBeneficiaires = [];
    public $selectAll = false;

    // Propriétés du formulaire d'ajout
    public $showAddModal = false;
    public $nom = '';
    public $prenom = '';
    public $email = '';
    public $date_naissance = '';
    public $lieu_naissance = '';
    public $password = '';
    public $password_confirmation = '';
    public $photoProfil;

    // Propriétés d'édition
    public $editingBeneficiaire = null;
    public $showEditModal = false;

    // Propriétés de confirmation de suppression
    public $confirmingDeletion = false;
    public $beneficiaireToDelete = null;

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'date_naissance' => 'required|date|before:today',
        'lieu_naissance' => 'required|string|max:255',
        'password' => 'required|string|min:8|confirmed',
        'photoProfil' => 'nullable|image|max:2048'
    ];

    protected $messages = [
        'nom.required' => 'Le nom est obligatoire.',
        'prenom.required' => 'Le prénom est obligatoire.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'L\'email doit être valide.',
        'email.unique' => 'Cet email est déjà utilisé.',
        'date_naissance.required' => 'La date de naissance est obligatoire.',
        'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
        'lieu_naissance.required' => 'Le lieu de naissance est obligatoire.',
        'password.required' => 'Le mot de passe est obligatoire.',
        'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        'photoProfil.image' => 'Le fichier doit être une image.',
        'photoProfil.max' => 'L\'image ne doit pas dépasser 2MB.'
    ];

    public function mount($carnetId)
    {
        $this->carnetId = $carnetId;
        $this->carnet = Carnet::with('adherentPrincipal.user')->findOrFail($carnetId);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedBeneficiaires = $this->getBeneficiaires()->pluck('id')->toArray();
        } else {
            $this->selectedBeneficiaires = [];
        }
    }

    public function getBeneficiaires()
    {
        $query = Adherent::with('user')
            ->where('carnet_id', $this->carnetId);

        // Recherche
        if (!empty($this->search)) {
            $query->whereHas('user', function ($q) {
                $q->where('nom', 'like', '%' . $this->search . '%')
                    ->orWhere('prenom', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })->orWhere('code_beneficiaire', 'like', '%' . $this->search . '%');
        }

        // Filtres de statut
        if ($this->statusFilter === 'active') {
            $query->where('statut', 'actif');
        } elseif ($this->statusFilter === 'inactive') {
            $query->where('statut', 'inactif');
        }

        // Tri
        switch ($this->sortField) {
            case 'nom':
                $query->join('users', 'adherents.user_id', '=', 'users.id')
                    ->orderBy('users.nom', $this->sortDirection);
                break;
            case 'email':
                $query->join('users', 'adherents.user_id', '=', 'users.id')
                    ->orderBy('users.email', $this->sortDirection);
                break;
            case 'date_naissance':
                $query->orderBy('date_naissance', $this->sortDirection);
                break;
            case 'date_entree':
                $query->orderBy('date_entree', $this->sortDirection);
                break;
            default:
                $query->orderBy('created_at', $this->sortDirection);
        }

        return $query->paginate($this->perPage);
    }

    public function getStatsProperty()
    {
        $totalBeneficiaires = Adherent::where('carnet_id', $this->carnetId)->count();
        $beneficiairesActifs = Adherent::where('carnet_id', $this->carnetId)
            ->where('statut', 'actif')->count();
        $beneficiairesInactifs = Adherent::where('carnet_id', $this->carnetId)
            ->where('statut', 'inactif')->count();

        return [
            'total' => $totalBeneficiaires,
            'actifs' => $beneficiairesActifs,
            'inactifs' => $beneficiairesInactifs,
            'nouveaux_ce_mois' => Adherent::where('carnet_id', $this->carnetId)
                ->whereMonth('created_at', now()->month)->count()
        ];
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->showAddModal = true;
    }

    public function closeAddModal()
    {
        $this->showAddModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function resetForm()
    {
        $this->nom = '';
        $this->prenom = '';
        $this->email = '';
        $this->date_naissance = '';
        $this->lieu_naissance = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->photoProfil = null;
    }

    public function addBeneficiaire()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            // Créer l'utilisateur
            $user = User::create([
                'nom' => $this->nom,
                'prenom' => $this->prenom,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'profil' => 'beneficiaire'
            ]);

            // Gérer l'upload de la photo
            $photoPath = null;
            if ($this->photoProfil) {
                $photoPath = $this->photoProfil->store('photos/beneficiaires', 'public');
            }

            // Générer le code bénéficiaire
            $codeBeneficiaire = 'BEN-' . str_pad(
                Adherent::where('carnet_id', $this->carnetId)->count() + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            // Créer l'adhérent
            Adherent::create([
                'user_id' => $user->id,
                'carnet_id' => $this->carnetId,
                'code_beneficiaire' => $codeBeneficiaire,
                'date_naissance' => $this->date_naissance,
                'lieu_naissance' => $this->lieu_naissance,
                'date_entree' => now(),
                'photoProfil' => $photoPath,
                'statut' => 'actif'
            ]);

            DB::commit();

            $this->closeAddModal();
            $this->dispatchBrowserEvent('beneficiaire-added', [
                'message' => 'Bénéficiaire ajouté avec succès!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatchBrowserEvent('error', [
                'message' => 'Erreur lors de l\'ajout du bénéficiaire: ' . $e->getMessage()
            ]);
        }
    }

    public function editBeneficiaire($beneficiaireId)
    {
        $this->editingBeneficiaire = Adherent::with('user')->findOrFail($beneficiaireId);

        $this->nom = $this->editingBeneficiaire->user->nom;
        $this->prenom = $this->editingBeneficiaire->user->prenom;
        $this->email = $this->editingBeneficiaire->user->email;
        $this->date_naissance = $this->editingBeneficiaire->date_naissance;
        $this->lieu_naissance = $this->editingBeneficiaire->lieu_naissance;

        $this->showEditModal = true;
    }

    public function updateBeneficiaire()
    {
        $rules = $this->rules;
        $rules['email'] = 'required|email|unique:users,email,' . $this->editingBeneficiaire->user_id;
        $rules['password'] = 'nullable|string|min:8|confirmed';

        $this->validate($rules);

        try {
            DB::beginTransaction();

            // Mettre à jour l'utilisateur
            $updateData = [
                'nom' => $this->nom,
                'prenom' => $this->prenom,
                'email' => $this->email,
            ];

            if (!empty($this->password)) {
                $updateData['password'] = Hash::make($this->password);
            }

            $this->editingBeneficiaire->user->update($updateData);

            // Gérer l'upload de la nouvelle photo
            $photoPath = $this->editingBeneficiaire->photoProfil;
            if ($this->photoProfil) {
                $photoPath = $this->photoProfil->store('photos/beneficiaires', 'public');
            }

            // Mettre à jour l'adhérent
            $this->editingBeneficiaire->update([
                'date_naissance' => $this->date_naissance,
                'lieu_naissance' => $this->lieu_naissance,
                'photoProfil' => $photoPath,
            ]);

            DB::commit();

            $this->closeEditModal();
            $this->dispatchBrowserEvent('beneficiaire-updated', [
                'message' => 'Bénéficiaire mis à jour avec succès!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatchBrowserEvent('error', [
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ]);
        }
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingBeneficiaire = null;
        $this->resetForm();
        $this->resetValidation();
    }

    public function confirmDelete($beneficiaireId)
    {
        $this->beneficiaireToDelete = $beneficiaireId;
        $this->confirmingDeletion = true;
    }

    public function deleteBeneficiaire()
    {
        try {
            $adherent = Adherent::findOrFail($this->beneficiaireToDelete);
            $user = $adherent->user;

            $adherent->delete();
            $user->delete();

            $this->confirmingDeletion = false;
            $this->beneficiaireToDelete = null;

            $this->dispatchBrowserEvent('beneficiaire-deleted', [
                'message' => 'Bénéficiaire supprimé avec succès!'
            ]);
        } catch (\Exception $e) {
            $this->dispatchBrowserEvent('error', [
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ]);
        }
    }

    public function bulkDelete()
    {
        if (empty($this->selectedBeneficiaires)) {
            $this->dispatchBrowserEvent('error', [
                'message' => 'Aucun bénéficiaire sélectionné.'
            ]);
            return;
        }

        try {
            DB::beginTransaction();

            $adherents = Adherent::whereIn('id', $this->selectedBeneficiaires)->get();
            $userIds = $adherents->pluck('user_id');

            Adherent::whereIn('id', $this->selectedBeneficiaires)->delete();
            User::whereIn('id', $userIds)->delete();

            DB::commit();

            $this->selectedBeneficiaires = [];
            $this->selectAll = false;

            $this->dispatchBrowserEvent('bulk-deleted', [
                'message' => count($adherents) . ' bénéficiaire(s) supprimé(s) avec succès!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatchBrowserEvent('error', [
                'message' => 'Erreur lors de la suppression en lot: ' . $e->getMessage()
            ]);
        }
    }

    public function exportBeneficiaires($format = 'pdf')
    {
        $this->dispatchBrowserEvent('export-started', [
            'format' => $format,
            'message' => 'Export en cours...'
        ]);

        // Ici vous pouvez implémenter la logique d'export
        // Pour l'instant, on simule juste l'export
        $this->dispatchBrowserEvent('export-completed', [
            'format' => $format,
            'message' => 'Export ' . strtoupper($format) . ' terminé!'
        ]);
    }

    public function render()
    {
        return view('livewire.carnet.beneficiaires-manager', [
            'beneficiaires' => $this->getBeneficiaires(),
            'stats' => $this->getStatsProperty()
        ]);
    }
}
