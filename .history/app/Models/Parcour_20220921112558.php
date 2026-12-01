<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcour extends Model
{
    use HasFactory;
    public function agencedep(){
        return $this->belongsTo(Agence::class, 'id_agencedep');
    }
    public function agencedes(){
        return $this->belongsTo(Agence::class, 'id_agencedes');
    }
    public function acheminements() {
        return $this->hasMany(Acheminement::class);
    }
}
