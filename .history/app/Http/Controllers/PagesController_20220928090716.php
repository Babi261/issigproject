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
    public function voirplan () {
        $agences = Agence::all();
        return view('resp.voir')->with('agences', $agences);
    }

    public function afficher (Request $request) {
        // $date_depot = $request->datedep;
        // $test = date('l', strtotime($date_depot));
        // dd($test);
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $acheminements = Acheminement::where('transit_id', $transit->id)->get();
        $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep->id)->where('id_agencedes','=', $agencedes->id)->get();

        $date_depot = $request->datedep;
        $datenow = date('d-m-Y');
        $date1 = date_create($request->datedep);
        $datededep = $date1->format('d-m-Y');






        if ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) == 'Monday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) != 'Monday') {
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        }

        if ($agencedep->frequence == 2 && date('l', strtotime($date_depot)) == 'Tuesday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) != 'Tuesday'){
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        }

        if ($agencedep->frequence == 3 && date('l', strtotime($date_depot)) == 'Wednesday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) != 'Monday') {
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        }

        if ($agencedep->frequence == 4 && date('l', strtotime($date_depot)) == 'Tursday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) != 'Monday'){
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        }

        if ($agencedep->frequence == 5 && date('l', strtotime($date_depot)) == 'Friday') {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) != 'Monday') {
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        }



        if ($agencedep->frequence == 1 && date('l', strtotime($date_depot)) == 'Monda') {
            $date_depart = $request->datedep;
        } elseif {
            
        }



        
        dd($date_depart);



        if ($agencedep->frequence == 0) {
            $date_depart = $request->datedep;
        } elseif ($agencedep->frequence === 1 && $date_depot != $datenow) {
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        } elseif ($agencedep->frequence === 2 && $date_depot != $datenow) {
            $date_depart = date("d-m-Y",strtotime("next tuesday", strtotime($date_depot)));
        } elseif ($agencedep->frequence === 3 && $date_depot != $datenow) {
            $date_depart = date("d-m-Y",strtotime("next wednesday", strtotime($date_depot)));
        } elseif ($agencedep->frequence === 4 && $date_depot != $datenow) {
            $date_depart = date("d-m-Y",strtotime("next tursday", strtotime($date_depot)));
        } elseif ($agencedep->frequence === 5 && $date_depot != $datenow) {
            $date_depart = date("d-m-Y",strtotime("next friday", strtotime($date_depot)));
        }

        // dd($date_depart);

        // if ($agencedep->frequence == 0) {
        //     $date_depart = $request->datedep;
        // } elseif ($agencedep->frequence === 1 && $date_depot == $datenow) {
        //     $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        // } elseif ($agencedep->frequence === 2 && $date_depot != $datenow) {
        //     $date_depart = date("d-m-Y",strtotime("next tuesday", strtotime($date_depot)));
        // } elseif ($agencedep->frequence === 3 && $date_depot != $datenow) {
        //     $date_depart = date("d-m-Y",strtotime("next wednesday", strtotime($date_depot)));
        // } elseif ($agencedep->frequence === 4 && $date_depot != $datenow) {
        //     $date_depart = date("d-m-Y",strtotime("next tursday", strtotime($date_depot)));
        // } elseif ($agencedep->frequence === 5 && $date_depot != $datenow) {
        //     $date_depart = date("d-m-Y",strtotime("next friday", strtotime($date_depot)));
        // }



        if ($agencedep->frequence === 1 &&  $datededep == date("d-m-Y",strtotime("next monday"))) {
            $date_depart = date("d-m-Y",strtotime("next monday", strtotime($date_depot)));
        } elseif ($agencedep->frequence === 1 && $datededep == $datenow) {
            $date_depart = $datededep;
        }


        if ($agencedep->frequence === 2 &&  $datededep == date("d-m-Y",strtotime("next tuesday"))) {
            $date_depart = $datededep;
        } elseif ($datededep == $datenow) {
            $date_depart = $datededep;
        }

        if ($agencedep->frequence === 3 &&  $datededep == date("d-m-Y",strtotime("next wednesday"))) {
            $date_depart = $datededep;
        } elseif ($datededep == $datenow) {
            $date_depart = $datededep;
        }

        if ($agencedep->frequence === 4 &&  $datededep == date("d-m-Y",strtotime("next tursday"))) {
            $date_depart = $datededep;
        } elseif ($datededep == $datenow) {
            $date_depart = $datededep;
        }

        if ($agencedep->frequence === 5 &&  $datededep == date("d-m-Y",strtotime("next friday"))) {
            $date_depart = $datededep;
        } elseif ($datededep == $datenow) {
            $date_depart = $datededep;
        }
        
        // dd($date_depart);

        // dd($date_depart);

        // if ($agencedep->frequence === 1 &&  $datededep == date("d-m-Y",strtotime("next monday"))) {
        //     $date_depart = $datededep;
        // }
        
        $date2 = date_create($date_depart);
        $datededepart = $date2->format('d-m-Y');

        // dd($datededepart);
        $diff=date_diff($date1,$date2);
        $freq = $diff->format("%a");

        if ($freq == 7) {
            $tmptrajet = $trajet->temptrajet;
            $date_livraison = date_add($date1, date_interval_create_from_date_string("$tmptrajet days"));
            $datelivs = $date_livraison->format('d-m-Y');

        } else {
            $date_avecfreq = date_add($date1, date_interval_create_from_date_string("$freq days"));
            $tmptrajet = $trajet->temptrajet;
            $date_livraison = date_add($date_avecfreq, date_interval_create_from_date_string("$tmptrajet days"));
    
            $datelivs = $date_livraison->format('d-m-Y');
        }

        return view('resp.result')->with('acheminements', $acheminements)->with('parcours',$parcours)->with('datelivs', $datelivs)->with('datedep', $datededep)->with('datedepart',$datededepart);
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
            // $parcours->trajet = json_encode($request->transit);
            $parcours->trajet = $request->transit[$i];
            $parcours->save();
        }

        return redirect('/dashboard');
}

    public function andrana () {
        $parcours = DB::table('parcours')->where('id', '=', 30)->get();
        return view('resp.test')->with('parcours', $parcours);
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

        return redirect('/dashboard');

        $acheminements = Acheminement::where('transit_id', $transit->id)->get();

        $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep->id)->where('id_agencedes','=', $agencedes->id)->get();

        return view('resp.result')->with('acheminements', $acheminements)->with('parcours',$parcours);
    }

    
}