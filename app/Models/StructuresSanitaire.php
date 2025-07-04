<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StructuresSanitaire extends Model
{
    use HasFactory;

    protected $table = 'structures_sanitaires';

    protected $fillable = [
        'typeStructure',
        'nomStructure',
        'adresse',
        'date_soins',
    ];

    protected $casts = [
        'date_soins' => 'datetime',
    ];

    /**
     * Relation avec les documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'structure_sanitaire_id');
    }

    /**
     * Accesseur pour le nom complet de la structure
     */
    public function getNomCompletAttribute(): string
    {
        return $this->nomStructure . ' (' . $this->typeStructure . ')';
    }
}
