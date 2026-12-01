<?php

namespace App\Models;
use App\Models\Envoi;
use App\Models\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Courrier extends Model
{
    use HasFactory;
    public function client(){
        return $this->belongsTo(Client::class);
    }
    // public function envois() {
    //     return $this->hasMany(Envoi::class);
    // }
}
