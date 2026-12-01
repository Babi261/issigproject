<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    //
    public function client () {
        $agences = Agence::all();
        return view('client.client')->with('agences', $agences);
    }
}
