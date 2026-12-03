<?php

namespace App\Http\Controllers\Admin;

use App\Models\Chambre;
use App\Models\Journal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TableauBordController extends AdminController
{
    public function index()
    {
        $aujourdhui = Carbon::today()->toDateString();
        $hotelIds = $this->hotelsAutorises()->pluck('id');

        $nbChambres = Chambre::whereIn('hotel_id', $hotelIds)->count();

        // chambres occupees ce soir
        $chambresOccupees = DB::table('chambre_reservation')
            ->join('reservations', 'reservations.id', '=', 'chambre_reservation.reservation_id')
            ->whereIn('reservations.hotel_id', $hotelIds)
            ->where('datedebut', '<=', $aujourdhui)
            ->where('datefin', '>', $aujourdhui)
            ->count();

        $stats = [
            'hotels' => $hotelIds->count(),
            'chambres' => $nbChambres,
            'occupation' => $nbChambres > 0 ? round($chambresOccupees * 100 / $nbChambres) : 0,
            'aVenir' => $this->reservationsAutorisees()->where('datedebut', '>', $aujourdhui)->count(),
            'clients' => $this->reservationsAutorisees()->distinct()->count('client_id'),
        ];

        // chiffre d'affaires du mois (reservations qui commencent ce mois-ci)
        $resaDuMois = $this->reservationsAutorisees()
            ->with(['hotel', 'chambres'])
            ->whereBetween('datedebut', [Carbon::now()->startOfMonth()->toDateString(), Carbon::now()->endOfMonth()->toDateString()])
            ->get();
        $stats['caMois'] = $resaDuMois->sum(fn ($r) => $r->montant());

        // nombre de reservations par mois sur les 6 derniers mois (pour le graphique)
        $parMois = [];
        for ($i = 5; $i >= 0; $i--) {
            $mois = Carbon::now()->startOfMonth()->subMonths($i);
            $parMois[] = [
                'libelle' => $mois->locale('fr')->isoFormat('MMM YY'),
                'nb' => $this->reservationsAutorisees()
                    ->whereBetween('datedebut', [$mois->toDateString(), $mois->copy()->endOfMonth()->toDateString()])
                    ->count(),
            ];
        }
        $max = max(1, max(array_column($parMois, 'nb')));

        $prochainesArrivees = $this->reservationsAutorisees()
            ->with(['hotel', 'client', 'chambres'])
            ->where('datedebut', '>=', $aujourdhui)
            ->orderBy('datedebut')
            ->limit(6)
            ->get();

        $journal = Journal::with('administrateur')
            ->when(!$this->admin()->estAdmin(), fn ($q) => $q->where('administrateur_id', $this->admin()->id))
            ->latest('id')
            ->limit(8)
            ->get();

        return view('admin.tableau', compact('stats', 'parMois', 'max', 'prochainesArrivees', 'journal'));
    }
}
