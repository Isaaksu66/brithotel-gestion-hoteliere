<?php

namespace App\Http\Controllers\Admin;

use App\Models\Administrateur;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

// Gestion des comptes du back-office (reserve aux administrateurs)
class AdministrateurController extends AdminController
{
    public function index()
    {
        return view('admin.administrateurs.index', [
            'comptes' => Administrateur::with('hotel')->orderBy('role')->orderBy('nom')->get(),
            'hotels' => Hotel::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => 'required|string|max:50',
            'mail' => 'required|email|max:100|unique:administrateurs,mail',
            'motpasse' => ['required', Password::min(10)->letters()->numbers()],
            'role' => 'required|in:admin,gerant',
            'hotel_id' => 'required_if:role,gerant|nullable|integer|exists:hotels,id',
        ], [
            'hotel_id.required_if' => 'Un gerant doit etre rattache a un hotel.',
        ]);

        $compte = Administrateur::create([
            'nom' => $donnees['nom'],
            'mail' => $donnees['mail'],
            'motpasse' => Hash::make($donnees['motpasse']),
            'role' => $donnees['role'],
            'hotel_id' => $donnees['role'] === 'gerant' ? $donnees['hotel_id'] : null,
            'actif' => true,
        ]);

        $this->journaliser('creation compte', "{$compte->mail} ({$compte->role})");
        return back()->with('succes', 'Le compte a ete cree.');
    }

    // activer / desactiver un compte
    public function basculer(Administrateur $administrateur)
    {
        if ($administrateur->id === $this->admin()->id) {
            return back()->with('erreur', 'Vous ne pouvez pas desactiver votre propre compte.');
        }

        $administrateur->actif = !$administrateur->actif;
        $administrateur->save();

        $this->journaliser($administrateur->actif ? 'activation compte' : 'desactivation compte', $administrateur->mail);
        return back()->with('succes', 'Le compte a ete mis a jour.');
    }

    // changer son propre mot de passe (accessible a tous les comptes)
    public function motDePasse()
    {
        return view('admin.administrateurs.motdepasse');
    }

    public function changerMotDePasse(Request $request)
    {
        $request->validate([
            'actuel' => 'required',
            'nouveau' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ]);

        $admin = $this->admin();
        if (!Hash::check($request->actuel, $admin->motpasse)) {
            return back()->withErrors(['actuel' => 'Le mot de passe actuel est incorrect.']);
        }

        $admin->motpasse = Hash::make($request->nouveau);
        $admin->save();

        $this->journaliser('changement mot de passe');
        return redirect()->route('admin.tableau')->with('succes', 'Mot de passe modifie.');
    }
}
