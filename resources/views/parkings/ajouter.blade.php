@extends('default');

@section('contenu')
    @if($errors)
        <ul style='color:red' >
            @foreach($errors->all() as $err )
                <li>{{$err}}</li>
            @endforeach
        </ul>
    @endif
    <form action="/insert" method='post' >
        @csrf
        <label for="ville">ville</label>
        <input type="text" name="ville" id="ville"><br>
        <label for="capacite">capacite</label>
        <input type="number" name="capacite" id="capacite"><br>
        <label for="prix_heure">Prix par heure</label>
        <input type="number" name="prix_heure" id="prix_heure"><br>
        <input type="submit" value='Ajouter' >
    </form>
@endsection