<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\LigneDemandeBonPharmacieStatus;

class LigneDemandeBonPharmacie extends Model
{
    protected $table = 'lignes_demandes_bons_pharmacie';

    protected $fillable = [
        'demande_bon_pharmacie_id',
        'medicament_id',
        'quantite_demandee',
        'quantite_approuvee',
        'prix_unitaire_au_moment_demande',
        'status',
        'admin_notes',
        'processed_at',
        'processed_by',
    ];

    protected $casts = [
        'status' => LigneDemandeBonPharmacieStatus::class,
        'prix_unitaire_au_moment_demande' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function demandeBonPharmacie(): BelongsTo
    {
        return $this->belongsTo(DemandeBonPharmacie::class);
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicaments::class);
    }

    public function processedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Calculer le sous-total approuvé
    public function getApprovedSubtotalAttribute()
    {
        return ($this->quantite_approuvee ?? 0) * $this->prix_unitaire_au_moment_demande;
    }
}
