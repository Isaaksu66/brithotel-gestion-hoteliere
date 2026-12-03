@extends('layout')

@section('contenu')
<h1>Nos hotels</h1>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Telephone</th>
        <th>Chambres</th>
        <th>Equipements</th>
        <th>Photos</th>
    </tr>
    @foreach ($lesHotels as $h)
    <tr>
        <td>{{ $h->nom }}</td>
        <td>{{ $h->rue1 }} {{ $h->rue2 }}<br>{{ $h->cp }} {{ $h->ville }}</td>
        <td>{{ $h->telephone }}</td>
        <td>{{ $h->chambres->count() }}</td>
        <td>
            @foreach ($h->equipements as $e)
                <img src="images/{{ $e->logo }}" width="25" title="{{ $e->libelle }}">
            @endforeach
        </td>
        <td>
            @foreach ($h->photos as $p)
                <img src="images/{{ $p->nomfichier }}" width="80">
            @endforeach
        </td>
    </tr>
    @endforeach
</table>
@endsection
