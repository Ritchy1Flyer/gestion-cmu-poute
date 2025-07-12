<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonDePharmacie extends Model
{
    protected $fillable = [
        'document_id',
        'medicament',
        'unite',
        'montant',
        'taux'
    ];

    protected $casts = [
        'unite' => 'decimal:2',
        'montant' => 'decimal:2',
        'taux' => 'decimal:2',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
