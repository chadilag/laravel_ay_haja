<?php

namespace App\Http\Controllers;

use App\Models\Parking;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function bonjourN($genre, $nom)
    {
        return view('bonjour', data: compact(['genre', 'nom']));
    }

    public function contact()
    {
        return view('contact');
    }

    public function test($name)
    {
        return view('test', compact(['name']));
    }

    public function parkings(Request $r)
    {
        $v = $r->input('city');
        $max = $r->input('max');
        $min = $r->input('min');
        $parkings_query = Parking::query();

        if ($v) {
            $parkings_query->where('ville', 'like', '%'.$v.'%');
        }
        if ($max) {
            $parkings_query->where('prix_heure', '<=', $max);
        }
        if ($min) {
            $parkings_query->where('prix_heure', '>=', $min);
        }
        $count = $parkings_query->get();
        $parkings = $parkings_query->orderBy('id', 'desc')->paginate(10);

        return view('parkings.parkings', compact('parkings', 'count'));
    }

    public function parkingDetail($id)
    {
        $parking = Parking::find($id);

        return view('parkings.parkingDetails', compact(['parking']));
    }

    public function ajouter()
    {
        return view('parkings.ajouter');
    }

    public function insert(Request $r)
    {
        $ville = $r->input('ville');
        $capacite = $r->input('capacite');
        $prix = $r->input('prix_heure');

        $r->validate([
            'ville' => 'required',
            'capacite' => 'required|numeric|min:20|max:5000',
            'prix_heure' => 'required|numeric|min:0|max:25|',
        ]);

        Parking::create([
            'ville' => $ville,
            'capacite' => $capacite,
            'prix_heure' => $prix,
        ]);

        return redirect('/parkings');
    }

    public function modifier_parking($id)
    {
        $v = Parking::findOrFail($id);

        return view('parkings.parkingModifier', compact('v'));
    }

    public function enregistrer_parking(Request $r, $id)
    {
        $p = Parking::findOrFail($id);
        $r->validate([
            'ville' => 'required',
            'capacite' => 'required|numeric|min:20|max:5000',
            'prix_heure' => 'required|numeric|min:0|max:40',
        ]);
        $p->update($r->except('_token'));

        return redirect('/parkings');
    }

    public function supprimer_parking($id)
    {
        $p = Parking::findOrFail($id);
        $p->delete();

        return redirect('/parkings');
    }

    public function search(Request $request)
    {
        $mot = $request->input('mot');
        $parkings = Parking::query()
            ->where('ville', 'like', "%{$mot}%")->get();

        return view('parkings.parkingComponent', compact('parkings'));
    }
}
