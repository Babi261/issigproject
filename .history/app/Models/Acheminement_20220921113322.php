<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acheminement extends Model
{
    use HasFactory;
    public function trajet(){
        return $this->belongsTo(Trajet::class, 'id_agencedes');
    }
    public function transit(){
        return $this->belongsTo(Transit::class, 'id_agencedes');
    }
    public function parcour(){
        return $this->belongsTo(Parcour::class, 'id_agencedes');
    }
}
