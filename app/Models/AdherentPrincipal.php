<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdherentPrincipal extends Model
{
    //

    protected $fillable = [
        'user_id',
        'date_entree',
        'numCni',
        'photoProfil',
        'date_naissance',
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
        return $this->hasOne(Carnet::class);
    }
}
