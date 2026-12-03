<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Hotel;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // US5 : choix de l'hotel et des dates puis affichage des chambres libres
    public function reservationSaisir(Request $request)
    {
        // il faut etre connecte
        if (session('client_id') == null) {
            return redirect()->route('connexion');
        }

        $lesHotels = Hotel::orderBy('nom', 'asc')->get();
        $lesChambres = null;
        $erreur = null;

        if (isset($request->cbohotel)) {
            $d1 = $request->datedebut;
            $d2 = $request->datefin;

            if ($d1 == "" || $d2 == "" || $d2 <= $d1) {
                $erreur = "Les dates ne sont pas bonnes";
            } else {
                // chambres de l'hotel qui ne sont pas deja reservees sur la periode
                $lesChambres = Chambre::where('hotel_id', $request->cbohotel)
                    ->whereNotIn('id', function ($query) use ($d1, $d2) {
                        $query->select('chambre_id')->from('chambre_reservation')
                            ->join('reservations', 'reservations.id', '=', 'chambre_reservation.reservation_id')
                            ->where('datedebut', '<', $d2)
                            ->where('datefin', '>', $d1);
                    })->get();
            }
        }

        return view('vuereservation', ['lesHotels' => $lesHotels, 'lesChambres' => $lesChambres, 'erreur' => $erreur]);
    }

    // US5 : enregistrer la reservation
    public function reservationCreer(Request $request)
    {
        if (session('client_id') == null) {
            return redirect()->route('connexion');
        }

        // il faut au moins une chambre
        if ($request->chkchambres == null) {
            return redirect()->route('reservation');
        }

        $laReservation = new Reservation();
        $laReservation->datedebut = $request->datedebut;
        $laReservation->datefin = $request->datefin;
        $laReservation->hotel_id = $request->cbohotel;
        $laReservation->client_id = session('client_id');
        $laReservation->save();

        // ajout des chambres dans chambre_reservation
        $laReservation->chambres()->attach($request->chkchambres);

        return redirect()->route('mesreservations');
    }

    // US6 : toutes les reservations du client connecte
    public function mesReservations()
    {
        if (session('client_id') == null) {
            return redirect()->route('connexion');
        }

        $lesReservations = Reservation::where('client_id', session('client_id'))->get();
        return view('vuemesreservations', ['lesReservations' => $lesReservations]);
    }
}
