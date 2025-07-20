<?php

namespace App\Models;

use App\Enums\Profil;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'profil' => Profil::class,
        'date_naissance' => 'datetime'
    ];

    /**
     * Vérifie si l'utilisateur a un profil spécifique
     */
    public function hasProfil(Profil $profil): bool
    {
        return $this->profil === $profil;
    }

    /**
     * Relation avec les adhérents (si cette table existe)
     */
    public function adherents(): HasMany
    {
        return $this->hasMany(Adherent::class);
    }

    /**
     * Relation avec les bénéficiaires
     */
    public function beneficiaires(): HasMany
    {
        return $this->hasMany(Beneficiaire::class);
    }

    /**
     * Relation avec les carnets créés (pour le gérant)
     */
    public function carnetsCrees(): HasMany
    {
        return $this->hasMany(Carnet::class, 'gerant_id');
    }

    /**
     * Relation avec les cotisations
     */
    public function cotisations(): HasMany
    {
        return $this->hasMany(Cotisation::class);
    }

    /**
     * Relation avec les documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * Accesseur pour le profil enum
     */
    public function getProfilEnumAttribute(): Profil
    {
        return $this->profil;
    }
}
