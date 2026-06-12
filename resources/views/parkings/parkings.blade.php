<x-app-layout>
    <div>
        <h1>Liste des parkings</h1>

        <form action="/parkings" method="GET">
            <input type="text" name="city" value="{{ request('city') }}" id="search">

            <button type="submit">Search</button><br>

            <label>Max</label>
            <input type="text" name="max" value="{{ request('max') }}">

            <label>Min</label>
            <input type="text" name="min" value="{{ request('min') }}">
        </form>

        <p>Résultats Trouvés : {{ count($count) }}</p>

        <button>
            <a href="/ajouter">Ajouter Parking</a>
        </button>

        @if (count($parkings) > 0)
            <table class="w-full border">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>ville</th>
                        <th>Prix par heure</th>
                        <th style="width:150px">Remplissage</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="parent">
                    @include('parkings.parkingComponent', compact('parkings'))
                </tbody>
            </table>
        @else
            <p>Aucun Resultat</p>
        @endif

        {!! $parkings->links() !!}

       <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#search').on('keyup', function() {
                    let search = $(this).val();
                    $.ajax({
                        url: '/search_parking',
                        type: 'GET',
                        data: { mot: search },
                        success: function(response) {
                            document.getElementById('parent').innerHTML = response;
                            // console.log(response)
                        }
                    });
                });
            });
        </script>
    </div>
</x-app-layout>
