<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public $timestamps = false;

    // une reservation a 1 hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // une reservation a 1 client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // une reservation a plusieurs chambres (table chambre_reservation)
    public function chambres()
    {
        return $this->belongsToMany(Chambre::class);
    }

    // nombre de nuits entre l'arrivee et le depart
    public function nbNuits(): int
    {
        return (int) Carbon::parse($this->datedebut)->diffInDays(Carbon::parse($this->datefin));
    }

    // montant = prix de la nuit x nombre de nuits x nombre de chambres
    public function montant(): float
    {
        return $this->nbNuits() * $this->chambres->count() * (float) ($this->hotel->prix ?? 0);
    }

    // statut calcule a partir des dates
    public function statut(): string
    {
        $aujourdhui = Carbon::today()->toDateString();
        if ($this->datefin <= $aujourdhui) {
            return 'terminee';
        }
        if ($this->datedebut <= $aujourdhui) {
            return 'en cours';
        }
        return 'a venir';
    }
}
