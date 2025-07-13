<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Medicaments extends Model
{
    protected $fillable = [
        'classe_therapeutique',
        'sous_classe',
        'dci_principe_actif',
        'dosage',
        'forme_galenique',
        'nom_commercial',
        'prix_maj',
        'tarif_ref_sen_csu',
        'taux_pec_sen_csu',
        'stock_quantity',
        'requires_prescription',
        'is_available',
    ];

    protected $casts = [
        'prix_maj' => 'decimal:2',
        'tarif_ref_sen_csu' => 'decimal:2',
        'taux_pec_sen_csu' => 'decimal:2',
        'stock_quantity' => 'integer',
        'requires_prescription' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function lignesDemandes(): HasMany
    {
        return $this->hasMany(LigneDemandeBonPharmacie::class, 'medicament_id');
    }

    // Vérifier si le stock est suffisant
    public function hasStock($quantity = 1)
    {
        return $this->stock_quantity >= $quantity;
    }

    // Réduire le stock
    public function reduceStock($quantity)
    {
        if ($this->hasStock($quantity)) {
            $this->decrement('stock_quantity', $quantity);
            return true;
        }
        return false;
    }
}
