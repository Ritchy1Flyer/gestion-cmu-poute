<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\DemandeBonPharmacieStatus;

class DemandeBonPharmacie extends Model
{
    protected $table = 'demandes_bons_pharmacie';

    protected $fillable = [
        'beneficiaire_id',
        'request_number',
        'doctor_name',
        'medical_reason',
        'prescription_file_path',
        'estimated_amount',
        'status',
        'admin_notes',
        'processed_by_user_id',
        'processed_at',
    ];

    protected $casts = [
        'status' => DemandeBonPharmacieStatus::class,
        'processed_at' => 'datetime',
        'estimated_amount' => 'decimal:2',
    ];

    public function beneficiaire(): BelongsTo
    {
        return $this->belongsTo(Beneficiaire::class);
    }

    public function lignesDemandes(): HasMany
    {
        return $this->hasMany(LigneDemandeBonPharmacie::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by_user_id');
    }

    // Accesseur pour le badge de statut
    public function getStatusBadgeAttribute()
    {
        return match ($this->status->value) {
            'pending' => '<span class="badge bg-warning">En attente</span>',
            'approved' => '<span class="badge bg-success">Approuvée</span>',
            'rejected' => '<span class="badge bg-danger">Rejetée</span>',
            'partial' => '<span class="badge bg-info">Partielle</span>',
            default => '<span class="badge bg-secondary">Inconnu</span>',
        };
    }

    // Calculer le montant total approuvé
    public function getTotalApprovedAmountAttribute()
    {
        return $this->lignesDemandes()
            ->where('status', 'approved')
            ->sum(\DB::raw('quantite_approuvee * prix_unitaire_au_moment_demande'));
    }
}
