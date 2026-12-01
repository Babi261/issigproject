<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Envoi extends Model
{
    use HasFactory;
    public function courrier(){
        return $this->belongsTo(Courrier::class);
    }
    public function agencedep(){
        return $this->belongsTo(Agence::class, 'id_AgenceExp');
    }
    public function agencedes(){
        return $this->belongsTo(Agence::class, 'id_AgenceDes');
    }
    public function clientexp(){
        return $this->belongsTo(Client::class, 'id_ClientExp');
    }
    public function clientdes(){
        return $this->belongsTo(Client::class, 'id_ClientDes');
    }
    public function localtransit(){
        return $this->belongsTo(Localtransit::class);
    }
}
