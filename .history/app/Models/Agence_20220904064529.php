<?php

namespace App\Models;

use App\Models\Envoi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agence extends Model
{
    use HasFactory;
    // public function envois() {
    //     return $this->belongsTo(Envoi::class);
    // }
    // public function envoi(){
    //     return $this->hasOne(Envoi::class);
    // }

}
