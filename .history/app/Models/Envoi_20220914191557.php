<?php

namespace App\Models;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Transit;
use App\Models\Courrier;
use App\Models\Localtransit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Envoi extends Model
{
    protected $dates = ['date_de_depart'];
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
    public function transit(){
        return $this->belongsTo(Transit::class);
    }
    public function historique(){
        return $this->belongsTo(Historique::class);
    }
}
