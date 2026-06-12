<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // IMPORTANT!

class Parking extends Model
{
    use HasFactory;
    protected $fillable = ['ville','capacite','prix_heure'];

    public function voitures(){
        return $this->hasMany(Voiture::class);
    }

    public function getPrixDhAttribute(){
        if($this->prix_heure==0){
            return 'Gratuit';
        }else{
            return $this->prix_heure.' Dh';
        }
    }

    public function getRemplissageAttribute(){
        return round((count($this->voitures)*100)/$this->capacite,2);
    }
}
