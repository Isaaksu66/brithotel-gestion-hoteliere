<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Historique des actions faites dans le back-office (qui a fait quoi et quand)
class Journal extends Model
{
    protected $table = 'journal';

    const UPDATED_AT = null;

    protected $fillable = ['administrateur_id', 'action', 'details'];

    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }
}
