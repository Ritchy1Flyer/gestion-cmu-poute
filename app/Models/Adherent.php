<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adherent extends Model
{
    protected $fillable = [
        'user_id',
        'date_entree',
        'numCni',
        'photoProfil',
        'lieu_naissance',
        'telephone'
    ];

    protected $casts = [
        'date_entree' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function carnet()
    {
        return $this->hasOne(Carnet::class, 'adherent_id');
    }

    // Adherant.php
    public function beneficiaire()
    {
        return $this->hasOne(Beneficiaire::class, 'user_id', 'user_id');
    }
}
