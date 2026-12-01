<?php

namespace App\Models;

use App\Models\Agence;
use App\Models\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Envoi extends Model
{
    use HasFactory;

    // public function agence(){
    //     return $this->belongsTo(Agence::class);
    // }

    public function client(){
        return $this->belongsTo(Client::class);
    }
}
