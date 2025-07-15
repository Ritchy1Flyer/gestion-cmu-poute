<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cotisation extends Model
{
    protected $fillable = [
        'user_id',
        'carnet_id',
        'code_beneficiaire',
        'periodicite',
        'typePaiement',
        'montant',
        'mode_paiement',
        'reference_paiement',
        'date_paiement',
        'date_expiration' // Correction du nom
    ];

    protected $casts = [
        'date_paiement' => 'datetime',
        'date_expiration' => 'datetime', // Correction du nom
        'montant' => 'decimal:2'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec le carnet
     */
    public function carnet(): BelongsTo
    {
        return $this->belongsTo(Carnet::class);
    }

    /**
     * Relation avec le bénéficiaire
     */
    public function beneficiaire(): BelongsTo
    {
        return $this->belongsTo(Beneficiaire::class, 'code_beneficiaire', 'code_beneficiaire');
    }

    /**
     * Accesseur pour le statut (expiré ou payé)
     */
    public function getStatutAttribute(): string
    {
        if (!$this->date_paiement) {
            return 'impayé';
        }

        $datePaiement = Carbon::parse($this->date_paiement);
        $now = now();
        $periodicite = strtolower($this->periodicite);

        $expiration = match ($periodicite) {
            'semestrielle' => $datePaiement->copy()->addMonths(6),
            'annuelle' => $datePaiement->copy()->addYear(),
            default => $datePaiement
        };

        return $now->greaterThan($expiration) ? 'expire' : 'paye';
    }

    /**
     * Accesseur pour la date d'expiration calculée
     */
    public function getDateExpirationCalculeeAttribute(): Carbon
    {
        $datePaiement = Carbon::parse($this->date_paiement);
        $periodicite = strtolower($this->periodicite);

        return match ($periodicite) {
            'semestrielle' => $datePaiement->copy()->addMonths(6),
            'annuelle' => $datePaiement->copy()->addYear(),
            default => $datePaiement
        };
    }

    /**
     * Scope pour les cotisations expirées
     */
    public function scopeExpirees($query)
    {
        return $query->whereRaw('
            CASE 
                WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                ELSE true
            END
        ');
    }

    /**
     * Scope pour les cotisations valides
     */
    public function scopeValides($query)
    {
        return $query->whereRaw('
            CASE 
                WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) > NOW()
                WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) > NOW()
                ELSE false
            END
        ');
    }
}
