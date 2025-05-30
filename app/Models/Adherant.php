<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adherant extends Model
{

    protected $fillable = [
    'user_id', 
    'carnet_id',
    'date_ajout',
    'date_naissance', 'adresse', 'telephone', 'photoProfil'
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
