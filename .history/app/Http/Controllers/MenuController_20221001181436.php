<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    //

    public function agence () {
        $agences = Agence::all();
        return view('resp.liste.listagence')->with('agences', $agences);
    }

    public function edit_agence ($id) {
        $agences = Agence::find($id);

        return view('resp.liste.edit_agence')->with('agences', $agence)

    }
}
