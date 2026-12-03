<?php

namespace App\Http\Controllers\Admin;

use App\Models\Equipement;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HotelController extends AdminController
{
    public function index()
    {
        $hotels = $this->hotelsAutorises()
            ->withCount(['chambres', 'reservations'])
            ->orderBy('nom')
            ->get();

        return view('admin.hotels.index', compact('hotels'));
    }

    // creation : reservee a l'administrateur
    public function create()
    {
        return view('admin.hotels.form', [
            'hotel' => new Hotel(),
            'equipements' => Equipement::orderBy('libelle')->get(),
            'equipementsHotel' => [],
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);

        $hotel = DB::transaction(function () use ($donnees, $request) {
            $hotel = new Hotel();
            $hotel->id = (Hotel::max('id') ?? 100) + 1; // id non auto-increment dans la base
            $this->remplir($hotel, $donnees);
            $hotel->save();
            $hotel->equipements()->sync($request->input('equipements', []));
            return $hotel;
        });

        $this->journaliser('creation hotel', $hotel->nom);
        return redirect()->route('admin.hotels.edit', $hotel)->with('succes', "L'hotel a ete cree.");
    }

    public function edit(Hotel $hotel)
    {
        $this->verifierHotel($hotel->id);

        return view('admin.hotels.form', [
            'hotel' => $hotel->load(['chambres' => fn ($q) => $q->withCount('reservations')]),
            'equipements' => Equipement::orderBy('libelle')->get(),
            'equipementsHotel' => $hotel->equipements()->pluck('equipements.id')->all(),
        ]);
    }

    public function update(Request $request, Hotel $hotel)
    {
        $this->verifierHotel($hotel->id);
        $donnees = $this->valider($request);

        DB::transaction(function () use ($hotel, $donnees, $request) {
            $this->remplir($hotel, $donnees);
            $hotel->save();
            $hotel->equipements()->sync($request->input('equipements', []));
        });

        $this->journaliser('modification hotel', $hotel->nom);
        return redirect()->route('admin.hotels.edit', $hotel)->with('succes', 'Les informations ont ete enregistrees.');
    }

    // suppression : reservee a l'administrateur, impossible si l'hotel a des reservations
    public function destroy(Hotel $hotel)
    {
        if ($hotel->reservations()->exists()) {
            return back()->with('erreur', "Impossible de supprimer un hotel qui a des reservations.");
        }

        DB::transaction(function () use ($hotel) {
            $hotel->equipements()->detach();
            $hotel->photos()->delete();
            $hotel->chambres()->delete();
            $hotel->delete();
        });

        $this->journaliser('suppression hotel', $hotel->nom);
        return redirect()->route('admin.hotels.index')->with('succes', "L'hotel a ete supprime.");
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'nom' => 'required|string|max:50',
            'rue1' => 'required|string|max:100',
            'rue2' => 'nullable|string|max:100',
            'cp' => ['required', 'regex:/^[0-9]{5}$/'],
            'ville' => 'required|string|max:50',
            'telephone' => 'nullable|string|max:20',
            'descourt' => 'nullable|string|max:500',
            'deslong' => 'nullable|string|max:3000',
            'prix' => 'required|numeric|min:0|max:10000',
            'equipements' => 'array',
            'equipements.*' => 'integer|exists:equipements,id',
        ], [
            'cp.regex' => 'Le code postal doit contenir 5 chiffres.',
        ]);
    }

    private function remplir(Hotel $hotel, array $donnees): void
    {
        foreach (['nom', 'rue1', 'rue2', 'cp', 'ville', 'telephone', 'descourt', 'deslong', 'prix'] as $champ) {
            $hotel->$champ = $donnees[$champ] ?? null;
        }
    }
}
