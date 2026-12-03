@extends('admin.layout')
@section('titre', 'Hôtels')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $admin->estAdmin() ? 'Hôtels' : 'Mon hôtel' }}</h1>
    @if ($admin->estAdmin())
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">+ Nouvel hôtel</a>
    @endif
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Nom</th><th>Ville</th><th>Téléphone</th><th class="text-end">Prix / nuit</th><th class="text-end">Chambres</th><th class="text-end">Réservations</th><th></th></tr>
        </thead>
        <tbody>
        @foreach ($hotels as $h)
            <tr>
                <td class="fw-semibold">{{ $h->nom }}</td>
                <td>{{ $h->cp }} {{ $h->ville }}</td>
                <td>{{ $h->telephone }}</td>
                <td class="text-end">{{ number_format($h->prix, 2, ',', ' ') }} €</td>
                <td class="text-end">{{ $h->chambres_count }}</td>
                <td class="text-end">{{ $h->reservations_count }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('admin.hotels.edit', $h) }}" class="btn btn-sm btn-outline-primary">Gérer</a>
                    @if ($admin->estAdmin() && $h->reservations_count == 0)
                        <form method="post" action="{{ route('admin.hotels.destroy', $h) }}" class="d-inline" onsubmit="return confirm('Supprimer cet hôtel et ses chambres ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
