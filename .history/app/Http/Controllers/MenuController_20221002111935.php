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
        // $agence = Agence::find();
        $this->validate($request, [
            'dirpm' => 'required',
            'moyen[]' => 'required',
            'freq' => 'required'
        ]);

        $agence = Agence::find($request->id);

        return view('resp.crud.editAgence');
    }
}
