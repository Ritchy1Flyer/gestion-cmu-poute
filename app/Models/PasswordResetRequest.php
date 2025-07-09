<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordResetRequest extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'email',
        'status',
        'requested_at',
        'processed_at',
        'processed_by',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur qui a fait la demande
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'administrateur qui a traité la demande
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Obtenir le badge de statut
     */
    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning">En attente</span>',
            'processed' => '<span class="badge bg-success">Traité</span>',
            'rejected' => '<span class="badge bg-danger">Rejeté</span>',
            default => '<span class="badge bg-secondary">Inconnu</span>',
        };
    }
}
