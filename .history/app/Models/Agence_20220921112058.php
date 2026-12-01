<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
