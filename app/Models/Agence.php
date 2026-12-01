<?php

namespace App\Models;

use App\Models\Trajet;
use App\Models\Parcour;
use App\Models\Transit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agence extends Model
{
    use HasFactory;
    public function trajets() {
        return $this->hasMany(Trajet::class);
    }
    public function transits() {
        return $this->hasMany(Transit::class);
    }
    public function parcours() {
        return $this->hasMany(Parcour::class);
    }
}
