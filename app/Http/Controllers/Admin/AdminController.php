<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrateur;
use App\Models\Hotel;
use App\Models\Journal;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;

// Classe mere des controleurs du back-office : gere les droits admin / gerant
abstract class AdminController extends Controller
{
    // le compte connecte (place dans la requete par le middleware AdminConnecte)
    protected function admin(): Administrateur
    {
        return request()->attributes->get('admin');
    }

    // les hotels que le compte connecte a le droit de voir
    protected function hotelsAutorises(): Builder
    {
        $admin = $this->admin();
        return $admin->estAdmin() ? Hotel::query() : Hotel::where('id', $admin->hotel_id);
    }

    // les reservations que le compte connecte a le droit de voir
    protected function reservationsAutorisees(): Builder
    {
        $admin = $this->admin();
        return $admin->estAdmin() ? Reservation::query() : Reservation::where('hotel_id', $admin->hotel_id);
    }

    // un gerant ne peut pas toucher a un autre hotel que le sien
    protected function verifierHotel(int $hotelId): void
    {
        $admin = $this->admin();
        if (!$admin->estAdmin() && (int) $admin->hotel_id !== $hotelId) {
            abort(403, "Vous n'avez pas acces a cet hotel.");
        }
    }

    // enregistre l'action dans le journal
    protected function journaliser(string $action, string $details = ''): void
    {
        Journal::create([
            'administrateur_id' => $this->admin()->id,
            'action' => $action,
            'details' => mb_substr($details, 0, 255),
        ]);
    }
}
