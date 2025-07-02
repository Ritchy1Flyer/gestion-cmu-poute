<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    protected $fillable = [
        'user_id',
        'carnet_id',
        'code_beneficiaire',
        'periodicite',
        'typePaiement',
        'montant',
        'date_paiement',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function carnet()
    {
        return $this->belongsTo(Carnet::class);
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class, 'code_beneficiaire', 'code_beneficiaire');
    }

    //  Accesseur pour le statut (expiré ou payé)
    public function getStatutAttribute()
    {
        $datePaiement = Carbon::parse($this->date_paiement);
        $now = now();

        $expiration = match ($this->periodicite) {
            'semestrielle' => $datePaiement->copy()->addMonths(6),
            'annuelle'     => $datePaiement->copy()->addYear(),
            default         => $datePaiement
        };

        return $now->greaterThan($expiration) ? 'expiré' : 'payé';
    }
}
