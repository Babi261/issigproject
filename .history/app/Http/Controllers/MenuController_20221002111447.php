<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    //

    public function agence () {
        $agences = Agence::all();
        return view('resp.crud.listagence')->with('agences', $agences);
    }

    public function editagence (Request $request) {
        $agence = Agence::find($id);

        return view('resp.crud.editAgence')->with('agence', $agence);
    }
}
