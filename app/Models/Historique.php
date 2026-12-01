<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;
    public function trajet(){
        return $this->belongsTo(Trajet::class);
    }
    public function transit(){
        return $this->belongsTo(Transit::class);
    }
    public function agence(){
        return $this->belongsTo(Agence::class);
    }
    public function parcour(){
        return $this->belongsTo(Parcour::class);
    }
}
