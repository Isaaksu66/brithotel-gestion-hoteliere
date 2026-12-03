@extends('admin.layout')
@section('titre', 'Réservation #' . $reservation->id)

@section('contenu')
<a href="{{ route('admin.reservations.index') }}" class="small">← Retour aux réservations</a>
<h1 class="h3 mb-4">Réservation #{{ $reservation->id }} <span class="badge bg-secondary fs-6 align-middle">{{ $reservation->statut() }}</span></h1>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h2 class="h6 text-muted">Séjour</h2>
            <dl class="row mb-0">
                <dt class="col-5">Hôtel</dt><dd class="col-7">{{ $reservation->hotel->nom }}</dd>
                <dt class="col-5">Arrivée</dt><dd class="col-7">{{ \Carbon\Carbon::parse($reservation->datedebut)->format('d/m/Y') }}</dd>
                <dt class="col-5">Départ</dt><dd class="col-7">{{ \Carbon\Carbon::parse($reservation->datefin)->format('d/m/Y') }}</dd>
                <dt class="col-5">Nuits</dt><dd class="col-7">{{ $reservation->nbNuits() }}</dd>
                <dt class="col-5">Chambres</dt><dd class="col-7">{{ $reservation->chambres->pluck('numero')->implode(', ') }}</dd>
                <dt class="col-5">Montant</dt>
                <dd class="col-7 fw-bold">{{ number_format($reservation->montant(), 2, ',', ' ') }} €
                    <div class="small fw-normal text-muted">{{ $reservation->nbNuits() }} nuit(s) × {{ $reservation->chambres->count() }} chambre(s) × {{ $reservation->hotel->prix }} €</div>
                </dd>
            </dl>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h2 class="h6 text-muted">Client</h2>
            <p class="mb-1 fw-semibold">{{ $reservation->client->nom }}</p>
            <p><a href="mailto:{{ $reservation->client->mail }}">{{ $reservation->client->mail }}</a></p>
            <a href="{{ route('admin.clients.show', $reservation->client) }}" class="btn btn-sm btn-outline-primary">Fiche client</a>
        </div></div>
    </div>
</div>

@if ($reservation->statut() !== 'terminee')
    <form method="post" action="{{ route('admin.reservations.destroy', $reservation) }}" class="mt-4" onsubmit="return confirm('Annuler cette réservation ? Les chambres seront libérées.')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger">Annuler la réservation</button>
    </form>
@endif
@endsection
