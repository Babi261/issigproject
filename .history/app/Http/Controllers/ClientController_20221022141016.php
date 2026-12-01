<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Agence;
use IntlDateFormatter;

use App\Models\Parcour;
use App\Models\Historique;
use App\Models\Acheminement;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    //
    public function test () {
        return view('client.testresultat');
    }

    public function manaoPDF ($id) {

        $acheminement = Acheminement::findOrFail($id);
        $parcours = Parcour::findOrFail($id);

        // dd($acheminement);


        // $data = [
        //     'acheminements' =>$acheminement,
        //     'parcours' => $parcours,

        // ];


        // $pdf = Pdf::loadView('client.test');
        // return $pdf->download('testresult.pdf');
    }



    public function client_map () {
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

        return view('client.map')->with('latitude', $latitude)->with('longitude', $longitude)->with('contact', $contact_agence)->with('lieux', $agence_lieu);
    }
    public function client () {
        $agences = Agence::all();
        return view('client.client')->with('agences', $agences);
    }

    public function afficher_resultat (Request $request) {

        $request->validate([
            'agencedep' => 'required',
            'agencedes' => 'required',
            'datedep' => 'required'
        ]);
        
        $fmt = new IntlDateFormatter('FR',
        IntlDateFormatter::FULL, 
        IntlDateFormatter::FULL);
        $fmt->setPattern('EEEE d LLLL');

        $fmtjour = new IntlDateFormatter('FR',
        IntlDateFormatter::FULL, 
        IntlDateFormatter::FULL);
        $fmtjour->setPattern('d');
        
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();

        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();

        // dd($transit->id);
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();

        // dd($trajet->distance);
        $acheminements = Acheminement::where('transit_id', $transit->id)->get();

        // dd($acheminements->id);

        // $parcexemple = Parcours::where('id_agencedep', $agencedep->id)

        $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep->id)->where('id_agencedes','=', $agencedes->id)->get();

        // dd($parcours->id);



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

        // dd($date_livraison);
        if (Carbon::parse($date_livraison)->format('l') == 'Sunday'){
            $date_livraison = date_add($date_livraison, date_interval_create_from_date_string("1 days"));
            $datelivs = $fmt->format($date_livraison);

        } 

        
        // dd($datelivs);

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

        // dd($datelivs);

        $agence_lieu = implode(",", $agli);
        $contact_agence = implode(",", $contact);
        $latitude = implode(",",$coords_lat);
        $longitude = implode(",",$coords_long);
        // $datelivraison = $fmtjour->format($datelivs);
        // dd($parcours->id);


        // $hist = new Historique;
        // $hist->trajet_id = $trajet->id;
        // $hist->transit_id = $transit->id;
        // $hist->parcour_id = $parcours->id;
        // $hist->type_courrier = $request->typecourrier;
        // $hist->date_de_depot = $datededep;
        // $hist->date_de_depart = $datededepart;
        // $hist->date_livraison =  $datelivs;

        // $hist->save();

        // dd($parcours->trajet);


        return view('client.resultat')->with('acheminements', $acheminements)->with('parcours',$parcours)->with('datelivs', $datelivs)->with('datedep', $datededep)->with('datedepart',$datededepart)->with('typecourrier', $typecourrier)->with('latitude', $latitude)->with('longitude', $longitude)->with('contact', $contact_agence)->with('lieux', $agence_lieu);


    }
}
