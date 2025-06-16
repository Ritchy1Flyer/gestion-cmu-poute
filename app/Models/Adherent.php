<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adherent extends Model
{

    protected $fillable = [
        'user_id',
        'carnet_id',
        'date_ajout',
        'date_naissance',
        'adresse',
        'telephone',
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
}
