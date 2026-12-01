<?php

namespace App\Models;

use App\Models\Agence;
use App\Models\Acheminement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trajet extends Model
{
    use HasFactory;
    public function agencedepot(){
        return $this->belongsTo(Agence::class, 'id_agencedep');
    }
    public function agencedestination(){
        return $this->belongsTo(Agence::class, 'id_agencedes');
    }

    public function acheminements() {
        return $this->hasMany(Acheminement::class);
    }
}
