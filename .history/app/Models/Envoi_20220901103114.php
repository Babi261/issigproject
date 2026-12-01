<?php

namespace App\Models;

use App\Models\Agence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Envoi extends Model
{
    use HasFactory;

    public function agence(){
        return $this->belongsTo(Agence::class);
    }

}
