@extends('admin.layout')
@section('titre', 'Clients')

@section('contenu')
<h1 class="h3 mb-3">Clients</h1>

<form method="get" class="d-flex gap-2 mb-3" style="max-width:420px">
    <input name="q" class="form-control" placeholder="Rechercher par nom ou mail" value="{{ $recherche }}">
    <button class="btn btn-primary">Rechercher</button>
</form>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Nom</th><th>Mail</th><th class="text-end">Réservations</th><th></th></tr></thead>
        <tbody>
        @forelse ($clients as $c)
            <tr>
                <td class="fw-semibold">{{ $c->nom }}</td>
                <td>{{ $c->mail }}</td>
                <td class="text-end">{{ $c->reservations_count }}</td>
                <td class="text-end"><a href="{{ route('admin.clients.show', $c) }}" class="btn btn-sm btn-outline-primary">Voir</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Aucun client.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $clients->links() }}</div>
@endsection
