<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LettreDeGarantie extends Model
{
    protected $fillable = [
        'document_id',
        'acte_service_garantie',
        'date_garantie',
        'montants',
        'partMs',
        'partBeneficiaire',
    ];

    protected $casts = [
        'date_garantie' => 'datetime',
        'montants' => 'decimal:2',
        'partMs' => 'decimal:2',
        'partBeneficiaire' => 'decimal:2',
    ];


    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function getMontantMsAttribute(): float
    {
        return $this->montants * ($this->partMs / 100);
    }

    public function getMontantBeneficiaireAttribute(): float
    {
        return $this->montants * ($this->partBeneficiaire / 100);
    }
}
