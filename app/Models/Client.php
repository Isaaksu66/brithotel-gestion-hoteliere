<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    public $timestamps = false;

    protected $hidden = ['motpasse'];

    // un client a plusieurs reservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
