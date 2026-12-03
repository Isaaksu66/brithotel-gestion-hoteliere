<?php

namespace App\Http\Controllers\Admin;

use App\Models\Chambre;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChambreController extends AdminController
{
    public function store(Request $request, Hotel $hotel)
    {
        $this->verifierHotel($hotel->id);

        $request->validate([
            'numero' => [
                'required', 'string', 'max:10',
                Rule::unique('chambres', 'numero')->where('hotel_id', $hotel->id),
            ],
        ], [
            'numero.unique' => 'Ce numero de chambre existe deja dans cet hotel.',
        ]);

        $chambre = new Chambre();
        $chambre->numero = $request->numero;
        $chambre->hotel_id = $hotel->id;
        $chambre->save();

        $this->journaliser('ajout chambre', "{$hotel->nom} - chambre {$chambre->numero}");
        return redirect()->route('admin.hotels.edit', $hotel)->with('succes', 'Chambre ajoutee.');
    }

    public function destroy(Chambre $chambre)
    {
        $this->verifierHotel($chambre->hotel_id);

        // on garde l'historique : une chambre deja reservee ne peut pas etre supprimee
        if ($chambre->reservations()->exists()) {
            return back()->with('erreur', "La chambre {$chambre->numero} a des reservations, elle ne peut pas etre supprimee.");
        }

        $chambre->delete();
        $this->journaliser('suppression chambre', "{$chambre->hotel->nom} - chambre {$chambre->numero}");

        return back()->with('succes', 'Chambre supprimee.');
    }
}
