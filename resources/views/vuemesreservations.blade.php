@extends('layout')

@section('contenu')
<h1>Mes reservations</h1>

@if ($lesReservations->count() > 0)
<table class="table table-bordered">
    <tr>
        <th>Hotel</th>
        <th>Arrivee</th>
        <th>Depart</th>
        <th>Chambres</th>
    </tr>
    @foreach ($lesReservations as $r)
    <tr>
        <td>{{ $r->hotel->nom }}</td>
        <td>{{ date('d/m/Y', strtotime($r->datedebut)) }}</td>
        <td>{{ date('d/m/Y', strtotime($r->datefin)) }}</td>
        <td>
            @foreach ($r->chambres as $c)
                {{ $c->numero }}
            @endforeach
        </td>
    </tr>
    @endforeach
</table>
@else
    <p>Vous n'avez pas de reservation.</p>
@endif
@endsection
