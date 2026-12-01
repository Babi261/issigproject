<?php

namespace App\Http\Controllers;
use App\Models\Agence;

use App\Models\Trajet;
use IntlDateFormatter;
use App\Models\Parcour;
use App\Models\Transit;
use App\Models\Acheminement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PagesController extends Controller
{
    
    public function voirplan () {
        $agences = Agence::all();
        return view('resp.voir')->with('agences', $agences);
    }

    public function afficher (Request $request) {
        $request->validate([
            'agencedep' => 'required',
            'agencedes' => 'required',
            'datedep' => 'required'
        ]);
        

        $fmt = new IntlDateFormatter('FR',
        IntlDateFormatter::FULL, 
        IntlDateFormatter::FULL);
        $fmt->setPattern('EEEE d LLL yyyy');
        
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminements = Acheminement::where('transit_id', $transit->id)->get();

        $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep->id)->where('id_agencedes','=', $agencedes->id)->get();

        $date_depot = $request->datedep;
        $datenow = date('d-m-Y');

        $date1 = date_create($request->datedep);

        $datededep = $fmt->format($date1);

        if ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) == 'Monday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) != 'Monday') {
            $date_depart = date("d-m-Y",strtotime("next Monday", strtotime($date_depot)));
        }
        

        if ($agencedep->frequence == 2 && date('l', strtotime($date_depot)) == 'Tuesday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 2 && date('l', strtotime($date_depot)) != 'Tuesday'){
            $date_depart = date("d-m-Y",strtotime("next Tuesday", strtotime($date_depot)));
        }

        // dd($date_depart);

        if ($agencedep->frequence == 3 && date('l', strtotime($date_depot)) == 'Wednesday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 3 && date('l', strtotime($date_depot)) != 'Wednesday') {
            $date_depart = date("d-m-Y",strtotime("next Wednesday", strtotime($date_depot)));
        }

        if ($agencedep->frequence == 4 && date('l', strtotime($date_depot)) == 'Tursday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 4 && date('l', strtotime($date_depot)) != 'Tursday'){
            $date_depart = date("d-m-Y",strtotime("next Tursday", strtotime($date_depot)));
        }

        if ($agencedep->frequence == 5 && date('l', strtotime($date_depot)) == 'Friday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 5 && date('l', strtotime($date_depot)) != 'Friday') {
            $date_depart = date("d-m-Y",strtotime("next Friday", strtotime($date_depot)));
        }

        // dd($date_depart);
        $date2 = date_create($date_depart);
        $datededepart = $fmt->format($date2);

        // dd($datededepart);
        $diff=date_diff($date1,$date2);
        $freq = $diff->format("%a");

        if ($freq == 7) {
            $tmptrajet = $trajet->temptrajet;
            $date_livraison = date_add($date1, date_interval_create_from_date_string("$tmptrajet days"));
            $datelivs = $fmt->format($date_livraison);

        } else {
            $date_avecfreq = date_add($date1, date_interval_create_from_date_string("$freq days"));
            $tmptrajet = $trajet->temptrajet;
            $date_livraison = date_add($date_avecfreq, date_interval_create_from_date_string("$tmptrajet days"));
            $datelivs = $fmt->format($date_livraison);
        }

        $typecourrier = $request->typecourrier;

        $coords = Agence::all();

        $coords_lat = [];
        for($i=0;$i<count($coords);$i++){
            $coords_lat[] = $coords[$i]->lat;
        }

        $coords_long = [];
        for($i=0;$i<count($coords);$i++){
            $coords_long[] = $coords[$i]->long;
        }

        $contact = [];
        for($i=0;$i<count($coords);$i++){
            $contact[] = $coords[$i]->contact;
        }

        $agli = [];
        for($i=0;$i<count($coords);$i++){
            $agli[] = $coords[$i]->lieu;
        }

        $agence_lieu = implode(",", $agli);
        $contact_agence = implode(",", $contact);
        $latitude = implode(",",$coords_lat);
        $longitude = implode(",",$coords_long);



        return view('resp.result')->with('acheminements', $acheminements)->with('parcours',$parcours)->with('datelivs', $datelivs)->with('datedep', $datededep)->with('datedepart',$datededepart)->with('typecourrier', $typecourrier)->with('latitude', $latitude)->with('longitude', $longitude)->with('contact', $contact_agence)->with('lieux', $agence_lieu);

        // $data = [
        //     'acheminements' => $acheminements,
        //     'parcours'=>$parcours,
        //     'datelivs'=> $datelivs,
        //     'datedep'=> $datededep,
        //     'datedepart'=> $datededepart,
        //     'typecourrier'=> $typecourrier,
        //     'latitude'=> $latitude,
        //     'longitude'=> $longitude,
        //     'contact'=> $contact_agence,
        //     'lieux'=> $agence_lieu
        // ];

        //     $pdf = PDF::loadView('resp.result', compact($data));
        //     return $pdf->download('testresult.pdf');
    }
    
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

        // $agencemoyen = DB::table('agences')->first('moyen');

        // dd($agencemoyen);
        return view('resp.ajout.transit')->with('agences', $agences);
    }
    public function parcours () {
        $agences = Agence::all();
        return view('resp.ajout.parcours')->with('agences', $agences);
    }

    public function map () {
        return view('resp.map');
    }

    
    public function agence_store (Request $request) {

        $request->validate([
            'lieu' => 'required',
            'dirpm' => 'required',
            'moyen' => 'required',
            'codepostal' => 'required',
            'freq' => 'required',
            'lat' => 'required',
            'long' => 'required'
        ]);

        $moyen = explode(',',$request->moyen[count(($request->moyen))-1]);
        $agence = new Agence;
        $agence->lieu = $request->lieu;
        $agence->dirpm = $request->dirpm;
        // $agence->moyen = $request->moyen;
        $agence->moyen = json_encode($moyen);
        $agence->codepostal = $request->codepostal;
        $agence->contact = $request->contact;
        $agence->email = $request->email;
        $agence->frequence = $request->freq;
        $agence->description = $request->description;
        $agence->lat = $request->lat;
        $agence->long = $request->long;
        $agence->save();

        Session::put('message', 'Ajout réussie');
        return redirect('/agences');
    }

    public function trajet_store (Request $request) {
        $request->validate([
            'distance' => 'required',
            'temptrajet' => 'required',
            'agencedep' => 'required',
            'agencedes' => 'required'
        ]);

        $trajet = new Trajet;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $trajet->id_agencedep = $agencedep->id;
        $trajet->id_agencedes = $agencedes->id;
        $trajet->distance = $request->distance;
        $trajet->temptrajet = $request->temptrajet;
        $trajet->save();
        Session::put('message', 'Ajout réussie');
        return redirect('/trajet');
    }

    public function transit_store (Request $request) {

        $request->validate([
            'agencedep' => 'required',
            'agencedes' => 'required'         
        ]);

        $transit = new Transit;
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $transit->moyendep = $request->moyendep;
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();

        $transit->id_agencedep = $agencedep->id;
        $transit->id_agencedes = $agencedes->id;
        $transit->lieutransit1 = $request->lieutransit1;
        $transit->moyen1 = $request->moyen1;

        $transit->lieutransit2 = $request->lieutransit2;
        $transit->moyen2 = $request->moyen2;

        $transit->lieutransit3 = $request->lieutransit3;
        $transit->moyen3 = $request->moyen3;

        $transit->lieutransit4 = $request->lieutransit4;
        $transit->moyen4 = $request->moyen4;
        $transit->save();
        Session::put('message', 'Ajout réussie');
        return redirect('/transit');
    }

    // public function moyentransport ($id){
    //     $moyen_agence = Agence::findOrfail($id);



    // }

    public function parcours_store (Request $request) {
        $request->validate([
            'agencedep' => 'required',
            'agencedes' => 'required'         
        ]);

        $tab = count($request->transit);
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $parcours = new Parcour;
        $parcours->id_agencedep = $agencedep->id;
        $parcours->id_agencedes = $agencedes->id;
        $parcours->trajet = json_encode($request->transit);

        $parcours->save();
        Session::put('message', 'Ajout réussie');
        return redirect('/parcours');
}

    public function andrana () {
        $parcours = DB::table('parcours')->where('id', '=', 30)->get();
        return view('resp.test')->with('parcours', $parcours);
    }

    public function acheminement_store (Request $request) {
        $request->validate([
            'agencedep' => 'required',
            'agencedes' => 'required'         
        ]);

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

        Session::put('message', 'Ajout réussie');
        return redirect('/acheminement');

        // $acheminements = Acheminement::where('transit_id', $transit->id)->get();

        // $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep->id)->where('id_agencedes','=', $agencedes->id)->get();

        // return view('resp.result')->with('acheminements', $acheminements)->with('parcours',$parcours);
    }

    public function modifier () {
        return view('resp.crud.editdashboard');
    }

    public function retour () {
        return view('resp.dashboard');
    }

    
}