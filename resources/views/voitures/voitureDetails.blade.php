@extends('default');

@section('contenu')
    <h1>{{$voiture->vehicule_name}}</h1>
    <p><strong>Matricule:</strong>{{$voiture->matricule}}</p>
    <p><strong>Parking Id:</strong>{{$voiture->parking_id}}</p>
    <p><strong>Km:</strong>{{$voiture->km}}</p>
@endsection