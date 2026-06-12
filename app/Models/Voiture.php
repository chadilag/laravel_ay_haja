<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Parking;
class voiture extends Model
{
    use HasFactory;
    protected $fillable = ['vehicule_name','matricule','km','parking_id'];

    function parking(){
        return $this->belongsTo(Parking::class);
    }

    public function getEtatAttribute(){
        if($this->matricule>1500){
            return 'color:green' ;
        }else{
            return 'color:red';
        }
    }
}
