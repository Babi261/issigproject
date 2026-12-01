<?php

namespace App\Models;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Courrier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Envoi extends Model
{
    use HasFactory;

    // public function agence(){
    //     return $this->belongsTo(Agence::class);
    // }
    
    // public function agence(){
    //     return $this->belongsTo(Agence::class);
    // }
    public function courrier(){
        return $this->belongsTo(Courrier::class);
    }
    public function agenceEnvoi(){
        return $this->hasOneThrough(Agence::class, Envoi::class); 
    }

}
