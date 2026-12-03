<?php

namespace App\Http\Controllers\Admin;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends AdminController
{
    public function index(Request $request)
    {
        $admin = $this->admin();
        $recherche = $request->input('q');

        $clients = Client::query()
            // un gerant ne voit que les clients qui ont reserve dans son hotel
            ->when(!$admin->estAdmin(), fn ($q) => $q->whereHas('reservations', fn ($r) => $r->where('hotel_id', $admin->hotel_id)))
            ->when($recherche, fn ($q) => $q->where(fn ($s) => $s
                ->where('nom', 'like', "%$recherche%")
                ->orWhere('mail', 'like', "%$recherche%")))
            ->withCount(['reservations' => fn ($r) => $admin->estAdmin() ? $r : $r->where('hotel_id', $admin->hotel_id)])
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();

        return view('admin.clients.index', compact('clients', 'recherche'));
    }

    public function show(Client $client)
    {
        $reservations = $this->reservationsAutorisees()
            ->where('client_id', $client->id)
            ->with(['hotel', 'chambres'])
            ->orderByDesc('datedebut')
            ->get();

        if (!$this->admin()->estAdmin() && $reservations->isEmpty()) {
            abort(403);
        }

        return view('admin.clients.show', [
            'client' => $client,
            'reservations' => $reservations,
            'total' => $reservations->sum(fn ($r) => $r->montant()),
        ]);
    }
}
