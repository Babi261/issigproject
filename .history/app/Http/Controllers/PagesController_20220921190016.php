<?php

namespace App\Http\Controllers;

use App\Models\Acheminement;
use DateTime;
use Carbon\Carbon;
use App\Models\Envoi;
use App\Models\Agence;
use App\Models\Client;
use App\Models\Transit;
use App\Models\Courrier;
use App\Models\Historique;
use App\Models\Parcour;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller
{
    
    public function acheminement () {
        $agences = Agence::all();
        return view('resp.ajout.acheminement')->with('agences', $agences);
    }

    public function agence () {
        return view('resp.ajout.agence');
    }

    public function trajet () {
        $agences = Agence::all();
        return view('resp.ajout.trajet')->with('agences', $agences);
    }

    public function transit () {
        $agences = Agence::all();
        return view('resp.ajout.transit')->with('agences', $agences);
    }
    public function parcours () {
        $agences = Agence::all();
        return view('resp.ajout.parcours')->with('agences', $agences);
    }

    public function result () {

        $acheminements = Acheminement::all();
        $parcours = DB::table('parcours')->where('id_agencedep','=', 1)->get('trajet');

        dd($parcours[2]);
        // dd($acheminements);
        $trajet['acheminements'] = $acheminements; 
        $trajet['parcours'] = $parcours; 
        $ar = array('acheminements'=> $acheminements,'parcours'=>$parcours);
        // dd($ar);
        return view('resp.result')->with('acheminements', $ar);
    }

    public function result_store (Request $request) {
        $acheminement = new Acheminement;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminement->trajet_id = $trajet->id;
        $acheminement->transit_id = $transit->id;
        $parcour = DB::table('parcours')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminement->parcour_id = $parcour->id;
        $acheminement->type_courrier = $request->typecourrier;
        $acheminement->date_de_depot = $request->datedep;
        $acheminement->save();
        return redirect('/dashboard');
    }
    
    public function agence_store (Request $request) {
        $agence = new Agence;
        $agence->lieu = $request->lieu;
        $agence->dirpm = $request->dirpm;
        $agence->moyen = $request->moyen;
        $agence->codepostal = $request->codepostal;
        $agence->contact = $request->contact;
        $agence->email = $request->email;
        $agence->frequence = $request->frequence;
        $agence->save();
        return redirect('/dashboard');
    }

    public function trajet_store (Request $request) {
        $trajet = new Trajet;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $trajet->id_agencedep = $agencedep->id;
        $trajet->id_agencedes = $agencedes->id;
        $trajet->temptrajet = $request->temptrajet;
        $trajet->save();
        return redirect('/dashboard');
    }

    public function transit_store (Request $request) {
        $transit = new Transit;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $transit->id_agencedep = $agencedep->id;
        $transit->id_agencedes = $agencedes->id;
        $transit->lieutransit1 = $request->lieutransit1;
        $transit->save();
        return redirect('/dashboard');
    }

    public function parcours_store (Request $request) {
        $tab = count($request->transit);
        for ($i=0; $i < $tab; $i++) { 
            $parcours = new Parcour;
            $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
            $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
            $parcours->id_agencedep = $agencedep->id;
            $parcours->id_agencedes = $agencedes->id;
            $parcours->trajet = $request->transit[$i];
            $parcours->save();
        }
        return redirect('/dashboard');
}

    public function acheminement_store (Request $request) {
        $acheminement = new Acheminement;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminement->trajet_id = $trajet->id;
        $acheminement->transit_id = $transit->id;
        $parcour = DB::table('parcours')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminement->parcour_id = $parcour->id;
        $acheminement->type_courrier = $request->typecourrier;
        $acheminement->date_de_depot = $request->datedep;
        $acheminement->save();


        $acheminement = new Acheminement;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminement->trajet_id = $trajet->id;
        $acheminement->transit_id = $transit->id;
        $parcour = DB::table('parcours')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminement->parcour_id = $parcour->id;
        $acheminement->type_courrier = $request->typecourrier;
        $acheminement->date_de_depot = $request->datedep;
        $acheminement->save();


        $acheminements = DB::table('acheminements')->where('trajet_id','=', $trajet)->first();
        $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep)->get('trajet');

        return view('resp.result')->with('acheminements', $aacheminements)->with('parcours', $parcours);

    }
}