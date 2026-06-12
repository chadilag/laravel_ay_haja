 @foreach ($parkings as $p)
     <tr>
         <td>{{ $p->id }}</td>
         <td>{{ $p->ville }}</td>
         <td>{{ $p->prixDh }}</td>
         <td>
             <div class="progress">
                 <div class="progress-bar" style='width:{{ $p->Remplissage }}%'>{{ $p->Remplissage }}%</div>
             </div>
         </td>
         <td>
             <a href="/parkings/{{ $p->id }}"><button>Detaille</button></a>
             <a href="/modifier/{{ $p->id }}"><button>Modifier</button></a>
             <form action="/supprimer/{{ $p->id }}" method="POST">
                 @csrf
                 @method('delete')
                 <input type="submit" value="supprimer">
             </form>
         </td>
     </tr>
 @endforeach
