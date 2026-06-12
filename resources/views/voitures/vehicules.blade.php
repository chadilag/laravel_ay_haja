@extends('default');
@section('contenu')
    <h1>la liste des voiture</h1>
    {{-- <p> Résultat Trouvés: {{ count($counter) }}</p> --}}
    <form action="/vehicules" method="GET" >
        <label>Name:</label>
        <input type="text" name='search' value='{{request('search')}}'  ><br>
        <input type="submit" value='enregistrer' >
    </form>
    <a href="/ajouter_voiture"><button>Ajouter Voiture</button></a>
    <table border="2" style="border-collapse: collapse">
        <tr>
            <th>id</th>
            <th>Marque</th>
            <th>Matricule</th>
            <th>Km</th>
            <th>Action</th>
        </tr>
        @foreach ($voitures as $v)
            <tr>
                <td>{{ $v->id }}</td>
                <td style={{ $v->Etat }}>{{ $v->vehicule_name }}</td>
                <td style={{ $v->Etat }}>{{ $v->matricule }}</td>
                <td style={{ $v->Etat }}>{{ $v->km }}</td>
                <td>
                    <a href='/voitureDetails/{{ $v->id }}'><button>Voir Details</button></a>
                    <a href='/modifier_voiture/{{ $v->id }}'><button>Modifier</button></a>
                    <form action="/supprimer_voiture/{{ $v->id }}" method="POST" style="display: hide">
                        @csrf
                        @method('delete')
                        <input type="submit" value='Supprimer' onclick="return confirm('are you sure')">
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    {!! $voitures->links() !!}
@endsection
