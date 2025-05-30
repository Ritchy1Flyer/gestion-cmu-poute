<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carnet extends Model
{
    //

    protected $fillable = ['adherent_principal_id', 'date_creation', 'date_expiration'];

    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    public function adherentPrincipal()
    {
        return $this->belongsTo(AdherantPrincipal::class);
    }

    public function adherentsSimples()
    {
        return $this->hasMany(Adherant::class);
    }

}
