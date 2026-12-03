<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrateur;
use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function formulaire()
    {
        if (session('admin_id')) {
            return redirect()->route('admin.tableau');
        }
        return view('admin.connexion');
    }

    public function connexion(Request $request)
    {
        $request->validate([
            'mail' => 'required|email',
            'motpasse' => 'required',
        ]);

        // protection contre les attaques par force brute : 5 essais par minute
        $cle = 'admin-connexion:' . $request->ip();
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            $secondes = RateLimiter::availableIn($cle);
            return back()->withInput()->withErrors(['mail' => "Trop de tentatives. Reessayez dans $secondes secondes."]);
        }

        $admin = Administrateur::where('mail', $request->mail)->first();

        if ($admin == null || !Hash::check($request->motpasse, $admin->motpasse) || !$admin->actif) {
            RateLimiter::hit($cle, 60);
            return back()->withInput()->withErrors(['mail' => 'Identifiants incorrects ou compte desactive.']);
        }

        RateLimiter::clear($cle);
        $request->session()->regenerate(); // evite la fixation de session
        session(['admin_id' => $admin->id]);

        $admin->derniere_connexion = now();
        $admin->save();

        Journal::create(['administrateur_id' => $admin->id, 'action' => 'connexion', 'details' => $request->ip()]);

        return redirect()->route('admin.tableau');
    }

    public function deconnexion(Request $request)
    {
        session()->forget('admin_id');
        $request->session()->regenerateToken();
        return redirect()->route('admin.connexion');
    }
}
