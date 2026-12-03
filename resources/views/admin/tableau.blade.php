@extends('admin.layout')
@section('titre', 'Tableau de bord')

@section('contenu')
<h1 class="h3 mb-4">Tableau de bord</h1>

<div class="row g-3 mb-4">
    @foreach ([
        ['Hôtels', $stats['hotels']],
        ['Chambres', $stats['chambres']],
        ["Taux d'occupation ce soir", $stats['occupation'] . ' %'],
        ['Réservations à venir', $stats['aVenir']],
        ['Clients', $stats['clients']],
        ['CA du mois', number_format($stats['caMois'], 0, ',', ' ') . ' €'],
    ] as [$libelle, $valeur])
        <div class="col-6 col-lg-2">
            <div class="card carte-stat shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $libelle }}</div>
                    <div class="fs-4 fw-bold">{{ $valeur }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6">Réservations par mois (date d'arrivée)</h2>
                <div class="d-flex align-items-end gap-2 mt-3" style="height:180px">
                    @foreach ($parMois as $m)
                        <div class="flex-fill text-center">
                            <div class="small fw-bold">{{ $m['nb'] }}</div>
                            <div class="barre" style="height: {{ round($m['nb'] * 140 / $max) }}px"></div>
                            <div class="small text-muted mt-1">{{ $m['libelle'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6">Prochaines arrivées</h2>
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Arrivée</th><th>Client</th><th>Hôtel</th><th>Chambres</th></tr></thead>
                    <tbody>
                    @forelse ($prochainesArrivees as $r)
                        <tr>
                            <td><a href="{{ route('admin.reservations.show', $r) }}">{{ \Carbon\Carbon::parse($r->datedebut)->format('d/m/Y') }}</a></td>
                            <td>{{ $r->client->nom }}</td>
                            <td>{{ $r->hotel->nom }}</td>
                            <td>{{ $r->chambres->pluck('numero')->implode(', ') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Aucune arrivée prévue.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6">Dernières actions</h2>
                <table class="table table-sm mb-0">
                    @forelse ($journal as $j)
                        <tr>
                            <td class="text-muted small" style="width:150px">{{ $j->created_at?->format('d/m/Y H:i') }}</td>
                            <td style="width:180px">{{ $j->administrateur->nom ?? 'compte supprimé' }}</td>
                            <td><span class="badge bg-secondary">{{ $j->action }}</span> {{ $j->details }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-muted">Aucune action enregistrée.</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
