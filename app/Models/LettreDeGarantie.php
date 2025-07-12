<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LettreDeGarantie extends Model
{
    protected $fillable = [
        'document_id',
        'acte_service_garatie',
        'date_garantie',
    ];

    protected $casts = [
        'date_garantie' => 'decimal:2',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
