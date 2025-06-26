<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carnet extends Model
{
    //

    protected $fillable = ['adherent_principal_id', 'date_creation', 'numero_carnet', 'date_expiration'];

    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    public function adherentPrincipal()
    {
        return $this->belongsTo(AdherentPrincipal::class);
    }

    public function adherentsSimples()
    {
        return $this->hasMany(Adherent::class);
    }
}
