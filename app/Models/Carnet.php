<?php

namespace App\Models;

use App\Enums\CarnetType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Carnet extends Model
{
    //

    protected $fillable = ['adherent_id', 'date_creation', 'type_carnet', 'numero_carnet', 'date_expiration'];

    protected $casts = [
        'date_creation' => 'datetime',
        'date_expiration' => 'datetime',
        'type_carnet' => \App\Enums\CarnetType::class,

    ];
    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function beneficiaires()
    {
        return $this->hasMany(Beneficiaire::class);
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }


    protected function status(): Attribute
    {
        return Attribute::get(function () {
            switch ($this->type_carnet) {
                case CarnetType::FAMILIAL:
                    return $this->beneficiaires()->count() >= 3 ? 'actif' : 'inactif';
                case CarnetType::ELEVE:
                    // Un carnet élève est actif dès que l'élève est inscrit (donc au moins 1 bénéficiaire)
                    return $this->beneficiaires()->count() >= 1 ? 'actif' : 'inactif';
                default:
                    // Gérer d'autres types de carnets ou un cas par défaut
                    return 'inconnu';
            }
        });
    }

    /**
     * Accesseur pour le nombre de bénéficiaires
     */
    public function getNombreBeneficiairesAttribute(): int
    {
        return $this->beneficiaires()->count();
    }

    /**
     * Accesseur pour le montant total des cotisations
     */
    public function getMontantTotalCotisationsAttribute(): float
    {
        return $this->cotisations()->sum('montant');
    }
}
