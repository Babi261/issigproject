<?php

namespace App\Models;

use App\Models\Trajet;
use App\Models\Parcour;
use App\Models\Transit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Acheminement extends Model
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
