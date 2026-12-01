<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acheminement extends Model
{
    use HasFactory;
    public function trajetsss(){
        return $this->belongsTo(Trajet::class);
    }
    public function transit(){
        return $this->belongsTo(Transit::class);
    }
    public function parcour(){
        return $this->belongsTo(Parcour::class);
    }
}
