<?php

namespace App\Http\Controllers;

use App\Models\Parking;
use App\Models\Voiture;
use Illuminate\Http\Request;

class VoitureController extends Controller
{
    public function vehicules(Request $r)
    {
        $name = $r->input('search');
        if (! $name) {
            $voitures = voiture::orderBy('id', 'desc')->paginate(10);
        } else {
            $voitures = Voiture::where('vehicule_name', 'like', '%'.$name.'%')->paginate(10);
        }

        return view('voitures.vehicules', compact('voitures'));
    }

    public function voitureDetails($id)
    {
        $voiture = voiture::find($id);

        return view('voitures.voitureDetails', compact(['voiture']));
    }

    public function modifier_voiture($id)
    {
        $v = Voiture::findOrFail($id);
        $parkings = Parking::all();

        return view('voitures.modifier', compact('v', 'parkings'));
    }

    public function enregistrer($id, Request $r)
    {
        $v = Voiture::findOrFail($id);
        // dd($r->all());
        $v->update($r->except('_token'));

        return redirect('/vehicules');
    }

    public function supprimer_voiture($id)
    {
        $v = Voiture::findOrFail($id);
        $v->delete();

        return redirect('/vehicules');
    }

    public function ajouter_voiture()
    {
        $parkings = Parking::all();

        return view('voitures.ajouter', compact('parkings'));
    }

    public function enregistrer_ajout(Request $r)
    {
        $r->validate([
            'vehicule_name' => 'required',
            'matricule' => 'required',
            'km' => 'required|numeric|max:10000|min:0',
            'parking_id' => 'required',
        ]);

        Voiture::create($r->except('_token'));

        return redirect('/vehicules');
    }
}
