<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Localtransit extends Model
{
    use HasFactory;
    
    public function agencedep(){
        return $this->belongsTo(Agence::class, 'id_AgenceExp');
    }
    public function agencedes(){
        return $this->belongsTo(Agence::class, 'id_AgenceDes');
    }
}
