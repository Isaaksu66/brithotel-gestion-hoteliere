<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    public $timestamps = false;

    public $incrementing = false; // l'id n'est pas auto-increment dans la base fournie

    protected $hidden = ['motpasse'];

    // un hotel a plusieurs chambres
    public function chambres()
    {
        return $this->hasMany(Chambre::class);
    }

    // un hotel a plusieurs photos
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    // un hotel a plusieurs equipements (table equipement_hotel)
    public function equipements()
    {
        return $this->belongsToMany(Equipement::class);
    }

    // un hotel a plusieurs reservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
