
@extends('default')
@section('title','bonjour')
@section('contenu')
    <h1>Bonjour @if($genre==='m')
                    Mr {{$nom}}
                @elseif($genre==='f')
                    Mme {{$nom}}
                @else
                    A tous
                @endif
    </h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere ipsa iste accusantium suscipit rem voluptatem impedit deserunt molestiae sed debitis, 
        laborum asperiores quo ad, nobis tempora dolorem quia optio. Eum.
    </p>
@endsection