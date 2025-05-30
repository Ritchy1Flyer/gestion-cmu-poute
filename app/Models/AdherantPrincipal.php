<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdherantPrincipal extends Model
{
    //

    protected $fillable = [
    'user_id',
    'date_ajout',
    'numCni',
    'photoProfil',
    'date_naissance',
    'adresse',
    'telephone'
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
