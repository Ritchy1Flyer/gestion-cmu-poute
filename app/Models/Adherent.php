<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adherent extends Model
{

    protected $fillable = [
        'user_id',
        'carnet_id',
        'date_entree',
        'code_beneficiaire',
        'lieu_naissance',
        'date_naissance',
        'photoProfil'
    ];

    protected $casts = [
        'date_entree' => 'datetime',
        'date_naissance' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function carnet()
    {
        return $this->belongsTo(Carnet::class);
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'code_beneficiaire', 'code_beneficiaire');
    }

    // Adherent.php
    /**
     * Relation avec les documents
     */
    public function documents()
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
}
