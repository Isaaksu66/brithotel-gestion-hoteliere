<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    // US1 : afficher tous les hotels
    public function listerHotels()
    {
        $lesHotels = Hotel::orderBy('nom', 'asc')->get();
        return view('vuehotels', ['lesHotels' => $lesHotels]);
    }

    // US2 : choisir un hotel dans la liste et afficher ses infos
    public function detailHotel(Request $request)
    {
        $lesHotels = Hotel::orderBy('nom', 'asc')->get();
        $unHotel = null;

        if (isset($request->cbohotel)) {
            $unHotel = Hotel::where('id', $request->cbohotel)->first();
        }

        return view('vuehotel', ['lesHotels' => $lesHotels, 'unHotel' => $unHotel]);
    }
}
