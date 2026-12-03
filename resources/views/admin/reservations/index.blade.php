@extends('admin.layout')
@section('titre', 'Réservations')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Réservations</h1>
    <a href="{{ route('admin.reservations.export', $filtres) }}" class="btn btn-outline-success">Exporter en CSV</a>
</div>

<form method="get" class="card card-body shadow-sm mb-3">
    <div class="row g-2 align-items-end">
        @if ($admin->estAdmin())
        <div class="col-md-3">
            <label class="form-label small">Hôtel</label>
            <select name="hotel" class="form-select">
                <option value="">Tous</option>
                @foreach ($hotels as $h)
                    <option value="{{ $h->id }}" @selected(($filtres['hotel'] ?? '') == $h->id)>{{ $h->nom }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="col-md-3">
            <label class="form-label small">Client (nom ou mail)</label>
            <input name="client" class="form-control" value="{{ $filtres['client'] ?? '' }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Statut</label>
            <select name="periode" class="form-select">
                <option value="">Tous</option>
                <option value="a_venir" @selected(($filtres['periode'] ?? '') == 'a_venir')>À venir</option>
                <option value="en_cours" @selected(($filtres['periode'] ?? '') == 'en_cours')>En cours</option>
                <option value="terminees" @selected(($filtres['periode'] ?? '') == 'terminees')>Terminées</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Séjour entre le</label>
            <input type="date" name="du" class="form-control" value="{{ $filtres['du'] ?? '' }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">et le</label>
            <input type="date" name="au" class="form-control" value="{{ $filtres['au'] ?? '' }}">
        </div>
        <div class="col-12 text-end">
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-link">Réinitialiser</a>
            <button class="btn btn-primary">Filtrer</button>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>N°</th><th>Client</th><th>Hôtel</th><th>Arrivée</th><th>Départ</th><th>Chambres</th><th class="text-end">Montant</th><th>Statut</th></tr>
        </thead>
        <tbody>
        @forelse ($reservations as $r)
            @php($statut = $r->statut())
            <tr>
                <td><a href="{{ route('admin.reservations.show', $r) }}">#{{ $r->id }}</a></td>
                <td>{{ $r->client->nom }}</td>
                <td>{{ $r->hotel->nom }}</td>
                <td>{{ \Carbon\Carbon::parse($r->datedebut)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($r->datefin)->format('d/m/Y') }}</td>
                <td>{{ $r->chambres->pluck('numero')->implode(', ') }}</td>
                <td class="text-end">{{ number_format($r->montant(), 2, ',', ' ') }} €</td>
                <td><span class="badge {{ ['a venir' => 'bg-primary', 'en cours' => 'bg-success', 'terminee' => 'bg-secondary'][$statut] }}">{{ $statut }}</span></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-4">Aucune réservation ne correspond à ces critères.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $reservations->links() }}</div>
@endsection
