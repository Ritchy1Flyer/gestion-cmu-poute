<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beneficiaire extends Model
{
    protected $fillable = [
        'user_id',
        'carnet_id',
        'date_entree',
        'code_beneficiaire',
        'lieu_naissance',
        'photoProfil'
    ];

    protected $casts = [
        'date_entree' => 'datetime',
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

    // Beneficiaire.php
    public function adherant()
    {
        return $this->hasOne(Adherent::class, 'user_id', 'user_id');
    }


    /**
     * Relation avec les cotisations
     */
    public function cotisations(): HasMany
    {
        return $this->hasMany(Cotisation::class, 'code_beneficiaire', 'code_beneficiaire');
    }

    /**
     * Relation avec les documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'user_id', 'user_id');
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute(): string
    {
        return $this->user->nom . ' ' . $this->user->prenom;
    }

    /**
     * Accesseur pour le statut des cotisations
     */
    public function getStatutCotisationAttribute(): string
    {
        $derniereCotisation = $this->cotisations()->latest('date_paiement')->first();

        if (!$derniereCotisation) {
            return 'aucune';
        }

        return $derniereCotisation->statut;
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeAvecStatut($query, $statut)
    {
        switch ($statut) {
            case 'aucune':
                return $query->doesntHave('cotisations');
            case 'paye':
                return $query->whereHas('cotisations', function ($q) {
                    $q->whereRaw('
                        CASE 
                            WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) > NOW()
                            WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) > NOW()
                            ELSE false
                        END
                    ');
                });
            case 'expire':
                return $query->whereHas('cotisations', function ($q) {
                    $q->whereRaw('
                        CASE 
                            WHEN periodicite = "Annuelle" THEN DATE_ADD(date_paiement, INTERVAL 1 YEAR) <= NOW()
                            WHEN periodicite = "Semestrielle" THEN DATE_ADD(date_paiement, INTERVAL 6 MONTH) <= NOW()
                            ELSE true
                        END
                    ');
                });
            default:
                return $query;
        }
    }
}
