<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Parcour;
use App\Models\Trajet;
use App\Models\Transit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    //

    public function agence () {
        $agences = Agence::all();
        return view('resp.crud.listagence')->with('agences', $agences);
    }

    public function editAgence (Request $request) {

        $moyen = explode(',',$request->moyen[count(($request->moyen))-1]);
        $agence = Agence::find($request->id);
        $agence->lieu = $request->lieu;
        $agence->dirpm = $request->dirpm;
        $agence->moyen = json_encode($moyen);
        $agence->codepostal = $request->codepostal;
        $agence->contact = $request->contact;
        $agence->email = $request->email;
        $agence->frequence = $request->freq;
        $agence->description = $request->description;
        $agence->update();

        return redirect('/listagence')->with('status', 'Modification agence : '. $agence->lieu .' réussie avec succès');
    }

    public function temptrajet () {
        $temptrajets = Trajet::all();
        $agences = Agence::all();
        return view('resp.crud.temptrajet')->with('temptrajets',  $temptrajets)->with('agences', $agences);
    }

    public function editTrajet (Request $request) {
        $trajet = Trajet::find($request->id);
        $trajet->distance = $request->distance;
        $trajet->temptrajet = $request->temptrajet;
        $trajet->update();
        return redirect('/temptrajet')->with('status', 'Modification trajet : [ '. $trajet->agencedepot->lieu .' - '. $trajet->agencedestination->lieu .' ] réussie avec succès');

    }

    public function edtransits () {
        $transits = Transit::all();
        return view('resp.crud.transit')->with('transits', $transits);
    }

    public function editTransit (Request $request) {

        $transits = Transit::find($request->id);

        $transits->id_agencedep = $request->agencedep;
        $transits->moyendep = $request->moyendep;
        $transits->id_agencedes = $request->agencedes;

        $transits->lieutransit1 = $request->lieutransit1;
        $transits->moyen1 = $request->moyen1;

        $transits->lieutransit2 = $request->lieutransit2;
        $transits->moyen2 = $request->moyen2;

        $transits->lieutransit3 = $request->lieutransit3;
        $transits->moyen3 = $request->moyen3;

        $transits->lieutransit4 = $request->lieutransit4;
        $transits->moyen4 = $request->moyen4;

        $transits->update();

        return redirect('/edtransit')->with('status', 'Modification transit : [ '. $transits->agencedep->lieu .' - '. $transits->agencedes->lieu .' ] réussie avec succès');
    }


    public function editParcours () {
        $parcours = Parcour::all();
        return view('resp.crud.parcours')->with('parcours', $parcours);

    }

    public function editLieu (Request $request) {
        $parcours = Parcour::find($request->id);
        $parcours->id_agencedep = $request->agencedep;
        $parcours->id_agencedes = $request->agencedes;
        $parcours->trajet = json_encode($request->transit);
        $parcours->update();
        return redirect('/editparcours')->with('status', 'Modification parcours : [ '. $parcours->agencedep->lieu .' - '. $parcours->agencedes->lieu .' ] réussie avec succès');
    }
}
