@extends('admin.layout')
@section('titre', $hotel->exists ? $hotel->nom : 'Nouvel hôtel')

@section('contenu')
<a href="{{ route('admin.hotels.index') }}" class="small">← Retour</a>
<h1 class="h3 mb-4">{{ $hotel->exists ? $hotel->nom : 'Nouvel hôtel' }}</h1>

<div class="row g-4">
    <div class="col-lg-8">
        <form method="post" action="{{ $hotel->exists ? route('admin.hotels.update', $hotel) : route('admin.hotels.store') }}" class="card shadow-sm">
            @csrf
            @if ($hotel->exists) @method('PUT') @endif
            <div class="card-body row g-3">
                <div class="col-md-8">
                    <label class="form-label">Nom *</label>
                    <input name="nom" class="form-control" maxlength="50" value="{{ old('nom', $hotel->nom) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Prix de la nuit (€) *</label>
                    <input name="prix" type="number" step="0.01" min="0" class="form-control" value="{{ old('prix', $hotel->prix) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Adresse *</label>
                    <input name="rue1" class="form-control" maxlength="100" value="{{ old('rue1', $hotel->rue1) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Complément d'adresse</label>
                    <input name="rue2" class="form-control" maxlength="100" value="{{ old('rue2', $hotel->rue2) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Code postal *</label>
                    <input name="cp" class="form-control" pattern="[0-9]{5}" value="{{ old('cp', $hotel->cp) }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Ville *</label>
                    <input name="ville" class="form-control" maxlength="50" value="{{ old('ville', $hotel->ville) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Téléphone</label>
                    <input name="telephone" class="form-control" maxlength="20" value="{{ old('telephone', $hotel->telephone) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Description courte</label>
                    <textarea name="descourt" class="form-control" rows="2" maxlength="500">{{ old('descourt', $hotel->descourt) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Description longue</label>
                    <textarea name="deslong" class="form-control" rows="5" maxlength="3000">{{ old('deslong', $hotel->deslong) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Équipements</label>
                    @php($coches = old('equipements', $equipementsHotel))
                    @foreach ($equipements as $e)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="{{ $e->id }}" id="eq{{ $e->id }}" @checked(in_array($e->id, $coches))>
                            <label class="form-check-label" for="eq{{ $e->id }}">{{ $e->libelle }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>

    @if ($hotel->exists)
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6">Chambres ({{ $hotel->chambres->count() }})</h2>
                <form method="post" action="{{ route('admin.chambres.store', $hotel) }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input name="numero" class="form-control form-control-sm" placeholder="N° de chambre" maxlength="10" required>
                    <button class="btn btn-sm btn-success text-nowrap">Ajouter</button>
                </form>
                <ul class="list-group list-group-flush" style="max-height:420px;overflow:auto">
                    @foreach ($hotel->chambres->sortBy('numero', SORT_NATURAL) as $c)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>Chambre {{ $c->numero }} <small class="text-muted">({{ $c->reservations_count }} résa)</small></span>
                            @if ($c->reservations_count == 0)
                                <form method="post" action="{{ route('admin.chambres.destroy', $c) }}" onsubmit="return confirm('Supprimer la chambre {{ $c->numero }} ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-link text-danger p-0">Supprimer</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
