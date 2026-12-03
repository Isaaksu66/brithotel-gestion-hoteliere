@extends('admin.layout')
@section('titre', $client->nom)

@section('contenu')
<a href="{{ route('admin.clients.index') }}" class="small">← Retour aux clients</a>
<h1 class="h3">{{ $client->nom }}</h1>
<p><a href="mailto:{{ $client->mail }}">{{ $client->mail }}</a></p>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card carte-stat shadow-sm"><div class="card-body">
        <div class="text-muted small">Réservations</div><div class="fs-4 fw-bold">{{ $reservations->count() }}</div>
    </div></div></div>
    <div class="col-6 col-md-3"><div class="card carte-stat shadow-sm"><div class="card-body">
        <div class="text-muted small">Total dépensé</div><div class="fs-4 fw-bold">{{ number_format($total, 2, ',', ' ') }} €</div>
    </div></div></div>
</div>

<div class="card shadow-sm">
    <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>N°</th><th>Hôtel</th><th>Arrivée</th><th>Départ</th><th>Chambres</th><th class="text-end">Montant</th></tr></thead>
        <tbody>
        @forelse ($reservations as $r)
            <tr>
                <td><a href="{{ route('admin.reservations.show', $r) }}">#{{ $r->id }}</a></td>
                <td>{{ $r->hotel->nom }}</td>
                <td>{{ \Carbon\Carbon::parse($r->datedebut)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($r->datefin)->format('d/m/Y') }}</td>
                <td>{{ $r->chambres->pluck('numero')->implode(', ') }}</td>
                <td class="text-end">{{ number_format($r->montant(), 2, ',', ' ') }} €</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Aucune réservation.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
