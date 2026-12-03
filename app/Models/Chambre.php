<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    public $timestamps = false;

    // une chambre a 1 hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // une chambre peut etre dans plusieurs reservations
    public function reservations()
    {
        return $this->belongsToMany(Reservation::class);
    }
}
