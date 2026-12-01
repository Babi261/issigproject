<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acheminement extends Model
{
    use HasFactory;
    public function trajet(){
        return $this->belongsTo(Agence::class, 'id_agencedes');
    }
    public function agencedes(){
        return $this->belongsTo(Agence::class, 'id_agencedes');
    }
    public function agencedes(){
        return $this->belongsTo(Agence::class, 'id_agencedes');
    }
}
