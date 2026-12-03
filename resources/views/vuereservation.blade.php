@extends('layout')

@section('contenu')
<h1>Reservation</h1>

@if ($erreur != null)
    <div class="alert alert-danger">{{ $erreur }}</div>
@endif

<!-- choix de l'hotel et des dates -->
<form method="get" action="<?= route('reservation') ?>" class="w-50">
    Hotel :
    <select name="cbohotel" class="form-select mb-2">
        @foreach ($lesHotels as $h)
            <option value="{{ $h->id }}" @if (request('cbohotel') == $h->id) selected @endif>{{ $h->nom }}</option>
        @endforeach
    </select>
    Date d'arrivee : <input type="date" name="datedebut" value="{{ request('datedebut') }}" class="form-control mb-2">
    Date de depart : <input type="date" name="datefin" value="{{ request('datefin') }}" class="form-control mb-2">
    <input type="submit" value="Voir les chambres libres" class="btn btn-primary">
</form>

<!-- choix des chambres -->
@if ($lesChambres != null)
    <h3 class="mt-4">Chambres libres</h3>
    @if ($lesChambres->count() > 0)
        <form method="post" action="<?= route('reservation') ?>">
            @csrf
            <input type="hidden" name="cbohotel" value="{{ request('cbohotel') }}">
            <input type="hidden" name="datedebut" value="{{ request('datedebut') }}">
            <input type="hidden" name="datefin" value="{{ request('datefin') }}">
            @foreach ($lesChambres as $c)
                <input type="checkbox" name="chkchambres[]" value="{{ $c->id }}"> Chambre {{ $c->numero }}<br>
            @endforeach
            <input type="submit" value="Reserver" class="btn btn-success mt-2">
        </form>
    @else
        <p>Aucune chambre libre pour ces dates.</p>
    @endif
@endif
@endsection
