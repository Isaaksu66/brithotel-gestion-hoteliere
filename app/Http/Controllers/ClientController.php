<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    // US3 : formulaire pour creer un compte
    public function clientSaisir()
    {
        return view('vueinscription');
    }

    // US3 : creation du compte
    public function clientCreer(Request $request)
    {
        // verification des champs
        if ($request->txtnom == "" || $request->txtmail == "" || $request->txtmdp == "") {
            return view('vueinscription', ['erreur' => "Tous les champs sont obligatoires"]);
        }
        if ($request->txtmdp != $request->txtmdp2) {
            return view('vueinscription', ['erreur' => "Les mots de passe ne sont pas pareils"]);
        }

        // on regarde si le mail existe deja
        $existe = Client::where('mail', $request->txtmail)->first();
        if ($existe != null) {
            return view('vueinscription', ['erreur' => "Ce mail est deja utilise"]);
        }

        $leClient = new Client();
        $leClient->nom = $request->txtnom;
        $leClient->mail = $request->txtmail;
        $leClient->motpasse = Hash::make($request->txtmdp); // mot de passe crypte
        $leClient->save();

        // le client est connecte directement
        session(['client_id' => $leClient->id, 'client_nom' => $leClient->nom]);

        return redirect()->route('accueil');
    }

    // US4 : formulaire de connexion
    public function connexionSaisir()
    {
        return view('vueconnexion');
    }

    // US4 : verification du mail et du mot de passe
    public function connexion(Request $request)
    {
        $leClient = Client::where('mail', $request->txtmail)->first();

        if ($leClient != null && Hash::check($request->txtmdp, $leClient->motpasse)) {
            session(['client_id' => $leClient->id, 'client_nom' => $leClient->nom]);
            return redirect()->route('accueil');
        }

        return view('vueconnexion', ['erreur' => "Mail ou mot de passe incorrect"]);
    }

    // US4 : deconnexion
    public function deconnexion()
    {
        session()->forget('client_id');
        session()->forget('client_nom');
        return redirect()->route('accueil');
    }
}
