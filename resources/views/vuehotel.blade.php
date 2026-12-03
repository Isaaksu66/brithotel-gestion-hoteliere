@extends('layout')

@section('contenu')
<h1>Fiche d'un hotel</h1>

<form method="get" action="<?= route('hotel') ?>">
    <select name="cbohotel" class="form-select w-50 d-inline">
        @foreach ($lesHotels as $h)
            <option value="{{ $h->id }}">{{ $h->nom }}</option>
        @endforeach
    </select>
    <input type="submit" value="Voir" class="btn btn-primary">
</form>

@if ($unHotel != null)
    <h2 class="mt-4">{{ $unHotel->nom }}</h2>
    <p>
        {{ $unHotel->rue1 }} {{ $unHotel->rue2 }} - {{ $unHotel->cp }} {{ $unHotel->ville }}<br>
        Tel : {{ $unHotel->telephone }}<br>
        Prix : {{ $unHotel->prix }} euros la nuit
    </p>
    <p><b>{{ $unHotel->descourt }}</b></p>
    <p>{{ $unHotel->deslong }}</p>

    <h4>Equipements</h4>
    @foreach ($unHotel->equipements as $e)
        <img src="images/{{ $e->logo }}" width="30"> {{ $e->libelle }}<br>
    @endforeach

    <h4 class="mt-3">Photos</h4>
    @foreach ($unHotel->photos as $p)
        <img src="images/{{ $p->nomfichier }}" width="250">
    @endforeach
@endif
@endsection
