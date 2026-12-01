<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    //

    public function agence () {
        return view('resp.liste.listagence');
    }
}
