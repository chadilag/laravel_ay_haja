@extends('default');

@section('contenu')
    <h1>Modifier Parking {{ $v->ville }}</h1>
    @if($errors)
        <ul style='color:red' >
            @foreach($errors->all() as $err )
                <li>{{$err}}</li>
            @endforeach
        </ul>
    @endif
        <form action="/enregistrer_parking/{{ $v->id }}" method="POST">
            @csrf
            <label for="">ville</label>
            <input type="text" name="ville" value={{ $v->ville }}><br>
            <label for="">Capacite</label>
            <input type="text" name="capacite" value={{ $v->capacite }}><br>
            <label for="">Prix Par heure</label>
            <input type="text" name="prix_heure" value={{ $v->prix_heure }}><br>

            <input type='submit' value='enregistrer' />
        </form>
@endsection
