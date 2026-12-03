<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Compte du back-office : un "admin" voit tous les hotels,
// un "gerant" ne voit que l'hotel dont il s'occupe.
class Administrateur extends Model
{
    public $timestamps = false;

    protected $fillable = ['nom', 'mail', 'motpasse', 'role', 'hotel_id', 'actif'];

    protected $hidden = ['motpasse'];

    protected $casts = [
        'actif' => 'boolean',
        'derniere_connexion' => 'datetime',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
