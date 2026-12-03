@extends('admin.layout')
@section('titre', 'Comptes & accès')

@section('contenu')
<h1 class="h3 mb-3">Comptes & accès</h1>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Nom</th><th>Mail</th><th>Rôle</th><th>Dernière connexion</th><th>État</th><th></th></tr></thead>
                <tbody>
                @foreach ($comptes as $c)
                    <tr class="{{ $c->actif ? '' : 'text-muted' }}">
                        <td>{{ $c->nom }}</td>
                        <td>{{ $c->mail }}</td>
                        <td>
                            <span class="badge {{ $c->estAdmin() ? 'bg-danger' : 'bg-info text-dark' }}">{{ $c->role }}</span>
                            @if ($c->hotel) <div class="small">{{ $c->hotel->nom }}</div> @endif
                        </td>
                        <td class="small">{{ $c->derniere_connexion?->format('d/m/Y H:i') ?? 'jamais' }}</td>
                        <td>{{ $c->actif ? 'Actif' : 'Désactivé' }}</td>
                        <td class="text-end">
                            @if ($c->id !== $admin->id)
                                <form method="post" action="{{ route('admin.comptes.basculer', $c) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm {{ $c->actif ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $c->actif ? 'Désactiver' : 'Activer' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-4">
        <form method="post" action="{{ route('admin.comptes.store') }}" class="card shadow-sm">
            @csrf
            <div class="card-body">
                <h2 class="h6">Nouveau compte</h2>
                <div class="mb-2"><label class="form-label small">Nom</label><input name="nom" class="form-control" value="{{ old('nom') }}" required></div>
                <div class="mb-2"><label class="form-label small">Mail</label><input type="email" name="mail" class="form-control" value="{{ old('mail') }}" required></div>
                <div class="mb-2"><label class="form-label small">Mot de passe (10 caractères min., lettres et chiffres)</label><input type="password" name="motpasse" class="form-control" required></div>
                <div class="mb-2">
                    <label class="form-label small">Rôle</label>
                    <select name="role" class="form-select">
                        <option value="gerant" @selected(old('role') == 'gerant')>Gérant d'un hôtel</option>
                        <option value="admin" @selected(old('role') == 'admin')>Administrateur</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Hôtel (pour un gérant)</label>
                    <select name="hotel_id" class="form-select">
                        <option value="">-</option>
                        @foreach ($hotels as $h)
                            <option value="{{ $h->id }}" @selected(old('hotel_id') == $h->id)>{{ $h->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary w-100">Créer le compte</button>
            </div>
        </form>
    </div>
</div>
@endsection
