<?php

namespace App\Http\Middleware;

use App\Models\Administrateur;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Protege les pages du back-office.
// Utilisation : ->middleware('admin') ou ->middleware('admin:admin') pour les pages reservees aux admins.
class AdminConnecte
{
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        $id = session('admin_id');
        $admin = $id ? Administrateur::with('hotel')->find($id) : null;

        if ($admin == null || !$admin->actif) {
            session()->forget('admin_id');
            return redirect()->route('admin.connexion');
        }

        if ($role === 'admin' && !$admin->estAdmin()) {
            abort(403, "Cette page est reservee aux administrateurs.");
        }

        $request->attributes->set('admin', $admin);
        view()->share('admin', $admin);

        return $next($request);
    }
}
