<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttestationSoins extends Model
{
    use HasFactory;

    protected $table = 'attestation_soins';

    protected $fillable = [
        'document_id',
        'naturePrestation',
        'partMs',
        'partBeneficiaire',
    ];

    protected $casts = [
        'partMs' => 'decimal:2',
        'partBeneficiaire' => 'decimal:2',
        'date_prestation' => 'datetime',
    ];

    /**
     * Relation avec le document
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Accesseur pour le montant à la charge du bénéficiaire
     */
    public function getMontantBeneficiaireAttribute(): float
    {
        return $this->montant_total * ($this->partBeneficiaire / 100);
    }

    /**
     * Accesseur pour le montant pris en charge par la mutuelle
     */
    public function getMontantMsAttribute(): float
    {
        return $this->montant_total * ($this->partMs / 100);
    }
}
