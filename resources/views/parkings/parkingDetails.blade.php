@extends('default');

@section('contenu')
    <h1>Parking {{ $parking->id }}</h1>
    <ul>
        <li><strong>Ville: </strong>{{ $parking->ville }}</li>
        <li><strong>capacite: </strong>{{ $parking->capacite }}</li>
        <li><strong>Nombre des Voitures: </strong>{{ count($parking->voitures) }}</li>
        <li><strong>prix par heure: </strong>{{ $parking->prix_heure }}</li>
    </ul>
    <h3>Voitures</h3>
    @if (count($parking->voitures) > 0)
        <table border="2" style="border-collapse: collapse">
            <tr>
                <th>Id</th>
                <th>Vehicule Name</th>
                <th>Matricule</th>
                <th>Km</th>
            </tr>
            @foreach ($parking->voitures as $v)
                <tr>
                    <td>{{ $v->id }}</td>
                    <td>{{ $v->vehicule_name }}</td>
                    <td>{{ $v->matricule }}</td>
                    <td>{{ $v->km }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>Aucun Voiture dans ce parking</p>
    @endif
@endsection
