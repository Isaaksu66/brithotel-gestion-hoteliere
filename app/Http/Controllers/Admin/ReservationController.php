<?php

namespace App\Http\Controllers\Admin;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends AdminController
{
    public function index(Request $request)
    {
        $reservations = $this->filtrer($request)
            ->with(['hotel', 'client', 'chambres'])
            ->orderByDesc('datedebut')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'hotels' => $this->hotelsAutorises()->orderBy('nom')->get(),
            'filtres' => $request->only(['hotel', 'client', 'periode', 'du', 'au']),
        ]);
    }

    public function show(Reservation $reservation)
    {
        $this->verifierHotel($reservation->hotel_id);
        $reservation->load(['hotel', 'client', 'chambres']);

        return view('admin.reservations.show', compact('reservation'));
    }

    // annulation : supprime la reservation et libere les chambres
    public function destroy(Reservation $reservation)
    {
        $this->verifierHotel($reservation->hotel_id);

        if ($reservation->statut() === 'terminee') {
            return back()->with('erreur', "Une reservation terminee ne peut pas etre annulee.");
        }

        $details = "#{$reservation->id} - {$reservation->client->nom} - {$reservation->hotel->nom}";

        DB::transaction(function () use ($reservation) {
            $reservation->chambres()->detach();
            $reservation->delete();
        });

        $this->journaliser('annulation reservation', $details);
        return redirect()->route('admin.reservations.index')->with('succes', 'La reservation a ete annulee.');
    }

    // export CSV (ouvrable dans Excel) avec les memes filtres que la liste
    public function export(Request $request)
    {
        $reservations = $this->filtrer($request)
            ->with(['hotel', 'client', 'chambres'])
            ->orderBy('datedebut')
            ->get();

        $this->journaliser('export reservations', $reservations->count() . ' lignes');

        return response()->streamDownload(function () use ($reservations) {
            $sortie = fopen('php://output', 'w');
            fwrite($sortie, "\xEF\xBB\xBF"); // BOM pour les accents dans Excel
            fputcsv($sortie, ['Numero', 'Hotel', 'Client', 'Mail', 'Arrivee', 'Depart', 'Nuits', 'Chambres', 'Montant (EUR)', 'Statut'], ';');
            foreach ($reservations as $r) {
                fputcsv($sortie, [
                    $r->id,
                    $r->hotel->nom,
                    $r->client->nom,
                    $r->client->mail,
                    Carbon::parse($r->datedebut)->format('d/m/Y'),
                    Carbon::parse($r->datefin)->format('d/m/Y'),
                    $r->nbNuits(),
                    $r->chambres->pluck('numero')->implode(' '),
                    number_format($r->montant(), 2, ',', ''),
                    $r->statut(),
                ], ';');
            }
            fclose($sortie);
        }, 'reservations_' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtrer(Request $request): Builder
    {
        $request->validate([
            'hotel' => 'nullable|integer',
            'client' => 'nullable|string|max:50',
            'periode' => 'nullable|in:a_venir,en_cours,terminees',
            'du' => 'nullable|date',
            'au' => 'nullable|date',
        ]);

        $aujourdhui = Carbon::today()->toDateString();

        return $this->reservationsAutorisees()
            ->when($request->filled('hotel'), fn ($q) => $q->where('hotel_id', $request->hotel))
            ->when($request->filled('client'), fn ($q) => $q->whereHas('client', fn ($c) => $c->where(fn ($s) => $s
                ->where('nom', 'like', '%' . $request->client . '%')
                ->orWhere('mail', 'like', '%' . $request->client . '%'))))
            ->when($request->periode === 'a_venir', fn ($q) => $q->where('datedebut', '>', $aujourdhui))
            ->when($request->periode === 'en_cours', fn ($q) => $q->where('datedebut', '<=', $aujourdhui)->where('datefin', '>', $aujourdhui))
            ->when($request->periode === 'terminees', fn ($q) => $q->where('datefin', '<=', $aujourdhui))
            ->when($request->filled('du'), fn ($q) => $q->where('datefin', '>', $request->du))
            ->when($request->filled('au'), fn ($q) => $q->where('datedebut', '<', $request->au));
    }
}
