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
        'date_ajout' => 'datetime',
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
}
