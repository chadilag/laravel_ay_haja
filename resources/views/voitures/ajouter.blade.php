@extends('default')

@section('contenu')
    <h1>Ajouter Voiture</h1>
    @if ($errors->any())
        <ul style='color:red' >
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    @endif
    <form action="/enregistrer_ajout" method="POST">
        @csrf
        <label for="">Name</label>
        <input type="text" name="vehicule_name"><br>
        <label for="">Matricule</label>
        <input type="text" name="matricule"><br>
        <label for="">Km</label>
        <input type="text" name="km"><br>
        <label for="">Parkings</label>
        <select name="parking_id">
            @foreach ($parkings as $p)
                <option value={{$p->id}}>-{{ $p->id }} {{ $p->ville }}</option>
            @endforeach
        </select><br>
        <input type="submit" value='enregistrer'>
    </form>
@endsection
