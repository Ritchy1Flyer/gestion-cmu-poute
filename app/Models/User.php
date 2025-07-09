<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Profil;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'profil',
        'date_naissance',
        'adresse',
        'telephone',
        'password',
        'email_verified_at'
    ];

    protected $casts = [
        'date_naissance' => 'datetime'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'profil' => Profil::class,
        ];
    }

    //Cette méthode vérifie si l’utilisateur a un profil unique et spécifique.
    public function hasProfil(Profil $profil): bool
    {
        return $this->profil === $profil;
    }

    //les differentes relations
    public function adherentPrincipal()
    {
        return $this->hasMany(AdherentPrincipal::class);
    }

    public function adherents()
    {
        return $this->hasMany(Adherent::class);
    }


    public function carnetsCrees() // pour le gérant
    {
        return $this->hasMany(Carnet::class, 'gerant_id');
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
