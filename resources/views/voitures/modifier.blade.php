@extends('default');

@section('contenu')
    <h1>Modifier un Voiture</h1>
    <form action="/enregistrer/{{$v->id}}" method="POST" >
        @csrf
        <label for="">Name</label>
        <input type="text" name="vehicule_name" value={{$v->vehicule_name}} ><br>
        <label for="">Matricule</label>
        <input type="text" name="matricule" value={{$v->matricule}} ><br>
        <label for="">Km</label>
        <input type="text" name="km" value={{$v->km}} ><br>
        <label for="">Parkings</label>
        <select name="parking_id" id="">
            @foreach($parkings as $p)
                <option  @if($p->id === $v->parking_id ) selected @endif value={{$p->id}}>-{{$p->id}} {{$p->ville}} </option>
            @endforeach
        </select>
        <input type='submit' value='enregistrer'/>
    </form>
@endsection