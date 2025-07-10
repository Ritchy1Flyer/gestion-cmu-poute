<?php

namespace App\Models;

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
        'requires_prescription',
        'is_available',
    ];

    protected $casts = [
        'prix_maj' => 'decimal:2',
        'tarif_ref_sen_csu' => 'decimal:2',
        'taux_pec_sen_csu' => 'decimal:2',
        'requires_prescription' => 'boolean',
        'is_available' => 'boolean',
    ];
}
