<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Carnet extends Model
{
    //

    protected $fillable = ['adherent_principal_id', 'date_creation', 'numero_carnet', 'date_expiration'];

    protected $casts = [
        'date_creation' => 'datetime',
        'date_expiration' => 'datetime'

    ];
    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    public function adherentPrincipal()
    {
        return $this->belongsTo(AdherentPrincipal::class);
    }

    public function adherents()
    {
        return $this->hasMany(Adherent::class);
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    protected function status(): Attribute
    {
        return Attribute::get(function () {
            return $this->adherents()->count() >= 3 ? 'actif' : 'inactif';
        });
    }
}
