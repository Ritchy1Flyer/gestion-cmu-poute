<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'carnet_id',
        'user_id',
        'code_beneficiaire',
        'structure_sanitaire_id',
        'typeDocument',
        'niveauPrestation',
        'typePriseEnCharge',
        'date_emission',
        'date_expiration',
    ];

    protected $casts = [
        'date_emission' => 'datetime',
        'date_expiration' => 'datetime',
    ];

    /**
     * Relation avec l'adhérent
     */
    public function beneficiare(): BelongsTo
    {
        return $this->belongsTo(Beneficiaire::class, 'user_id', 'user_id');
    }

    /**
     * Relation avec les attestations de soins
     */
    public function attestations(): HasMany
    {
        return $this->hasMany(AttestationSoins::class);
    }

    public function document()
    {
        return $this->belongsTo(Carnet::class);
    }

    /**
     * Relation avec la structure sanitaire
     */
    public function structureSanitaire(): BelongsTo
    {
        return $this->belongsTo(StructuresSanitaire::class, 'structure_sanitaire_id');
    }

    /**
     * Relation avec le carnet
     */
    public function carnet(): BelongsTo
    {
        return $this->belongsTo(Carnet::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour les documents actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('date_expiration', '>', now());
    }

    /**
     * Scope pour les documents expirés
     */
    public function scopeExpires($query)
    {
        return $query->where('date_expiration', '<=', now());
    }

    /**
     * Accesseur pour vérifier si le document est actif
     */
    public function getIsActifAttribute(): bool
    {
        return $this->date_expiration > now();
    }

    /**
     * Accesseur pour le statut du document
     */
    public function getStatutAttribute(): string
    {
        return $this->is_actif ? 'Actif' : 'Expiré';
    }

    public function bonPharmacies()
    {
        return $this->hasMany(BonDePharmacie::class);
    }

    public function lettre_garantie()
    {
        return $this->hasMany(LettreDeGarantie::class);
    }
    public function getPartMutuelleAttribute()
    {
        $bonPharmacies = $this->bonPharmacies;

        return $bonPharmacies->sum(function ($bon) {
            return $bon->montant * $bon->unite * 0.5;
        });
    }



    public function getTotalPartMsAttribute()
    {
        return $this->attestations->sum(function ($attestation) {
            return $attestation->montant_ms;
        });
    }

    public function getTotalPartBeneficiaireAttribute()
    {
        return $this->attestations->sum(function ($attestation) {
            return $attestation->montant_beneficiaire;
        });
    }

    public function getTotalPartMsLettresAttribute()
    {
        return $this->lettre_garantie->sum(function ($lettre) {
            return $lettre->montant_ms;
        });
    }

    public function getTotalPartBeneficiaireLettresAttribute()
    {
        return $this->lettre_garantie->sum(function ($lettre) {
            return $lettre->montant_beneficiaire;
        });
    }
}
