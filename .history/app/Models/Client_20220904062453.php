<?php

namespace App\Models;

use App\Models\Envoi;
use App\Models\Courrier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;
    // public function courriers() {
    //     return $this->hasMany(Courrier::class);
    // }

    // public function envois() {
    //     return $this->hasMany(Envoi::class);
    // }
}
