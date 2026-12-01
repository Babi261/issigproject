<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Trajet;
use IntlDateFormatter;
use App\Models\Parcour;
use App\Models\Transit;
use App\Models\Acheminement;
use App\Services\DispatchSchedule;
use Carbon\CarbonImmutable;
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
            'typecourrier' => 'required|in:lettreRapida,colis,lettreOrdinaire,lettreRecommande,autreObjet,sps',
            'agencedep' => 'required|different:agencedes|exists:agences,lieu',
            'agencedes' => 'required|exists:agences,lieu',
            'datedep' => 'required|date'
        ]);
        

        $fmt = new IntlDateFormatter('FR',
        IntlDateFormatter::FULL, 
        IntlDateFormatter::FULL);
        $fmt->setPattern('EEEE d LLL yyyy');
        
        $agencedep = DB::table('agences')->where('lieu', '=', $request->agencedep)->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $request->agencedes)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();

        if (!$transit || !$trajet) {
            return redirect()->back()->withInput()->withErrors([
                'agencedes' => 'Aucun itinéraire n’est configuré entre ces deux agences.',
            ]);
        }

        $acheminements = Acheminement::where('transit_id', $transit->id)->get();

        if ($acheminements->isEmpty()) {
            return redirect()->back()->withInput()->withErrors([
                'agencedes' => 'Aucun plan d’acheminement n’est disponible pour ce trajet.',
            ]);
        }

        $parcours = DB::table('parcours')->where('id_agencedep','=', $agencedep->id)->where('id_agencedes','=', $agencedes->id)->get();

        $schedule = new DispatchSchedule();
        $depositDate = CarbonImmutable::parse($request->datedep);
        $departureDate = $schedule->departureDate($request->datedep, (int) $agencedep->frequence);
        $deliveryDate = $schedule->deliveryDate($departureDate, (int) $trajet->temptrajet);
        $datededep = $fmt->format($depositDate);
        $datededepart = $fmt->format($departureDate);
        $datelivs = $fmt->format($deliveryDate);

        $typecourrier = $request->typecourrier;

        $coords = Agence::query()->get(['lat', 'long', 'contact', 'lieu']);
        $agence_lieu = $coords->pluck('lieu')->implode(',');
        $contact_agence = $coords->pluck('contact')->implode(',');
        $latitude = $coords->pluck('lat')->implode(',');
        $longitude = $coords->pluck('long')->implode(',');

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
            'lieu' => 'required|string|max:255',
            'dirpm' => 'required|in:Antananarivo,Mahajanga,Toamasina,Antsiranana,Toliara,Fianarantsoa',
            'moyen' => 'required|array|min:1',
            'moyen.*' => 'required|string|in:Voiture (Paositra),Voiture (taxi-brousse),Moto,Maritime',
            'codepostal' => 'required|string|max:20',
            'contact' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'freq' => 'required|integer|between:0,5',
            'lat' => 'required|numeric|between:-90,90',
            'long' => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
        ]);

        $moyen = array_values(array_unique(array_filter(array_map(
            'trim',
            explode(',', implode(',', $request->input('moyen')))
        ))));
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
        $validated = $request->validate([
            'distance' => 'required|integer|min:0',
            'temptrajet' => 'required|integer|min:0',
            'agencedep' => 'required|different:agencedes|exists:agences,lieu',
            'agencedes' => 'required|exists:agences,lieu',
        ]);

        $trajet = new Trajet;
        $agencedep = DB::table('agences')->where('lieu', '=', $validated['agencedep'])->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $validated['agencedes'])->first();
        $trajet->id_agencedep = $agencedep->id;
        $trajet->id_agencedes = $agencedes->id;
        $trajet->distance = $validated['distance'];
        $trajet->temptrajet = $validated['temptrajet'];
        $trajet->save();
        Session::put('message', 'Ajout réussie');
        return redirect('/trajet');
    }

    public function transit_store (Request $request) {

        $validated = $request->validate([
            'agencedep' => 'required|different:agencedes|exists:agences,lieu',
            'agencedes' => 'required|exists:agences,lieu',
            'moyendep' => 'nullable|string|max:255',
            'lieutransit1' => 'nullable|string|max:255',
            'moyen1' => 'nullable|string|max:255',
            'lieutransit2' => 'nullable|string|max:255',
            'moyen2' => 'nullable|string|max:255',
            'lieutransit3' => 'nullable|string|max:255',
            'moyen3' => 'nullable|string|max:255',
            'lieutransit4' => 'nullable|string|max:255',
            'moyen4' => 'nullable|string|max:255',
        ]);

        $transit = new Transit;
        $agencedep = DB::table('agences')->where('lieu', '=', $validated['agencedep'])->first();
        $transit->moyendep = $validated['moyendep'] ?? null;
        $agencedes = DB::table('agences')->where('lieu', '=', $validated['agencedes'])->first();

        $transit->id_agencedep = $agencedep->id;
        $transit->id_agencedes = $agencedes->id;
        $transit->lieutransit1 = $validated['lieutransit1'] ?? null;
        $transit->moyen1 = $validated['moyen1'] ?? null;

        $transit->lieutransit2 = $validated['lieutransit2'] ?? null;
        $transit->moyen2 = $validated['moyen2'] ?? null;

        $transit->lieutransit3 = $validated['lieutransit3'] ?? null;
        $transit->moyen3 = $validated['moyen3'] ?? null;

        $transit->lieutransit4 = $validated['lieutransit4'] ?? null;
        $transit->moyen4 = $validated['moyen4'] ?? null;
        $transit->save();
        Session::put('message', 'Ajout réussie');
        return redirect('/transit');
    }

    // public function moyentransport ($id){
    //     $moyen_agence = Agence::findOrfail($id);



    // }

    public function parcours_store (Request $request) {
        $request->validate([
            'agencedep' => 'required|different:agencedes|exists:agences,lieu',
            'agencedes' => 'required|exists:agences,lieu',
            'transit' => 'required|array|min:1',
            'transit.*' => 'required|string|max:255',
        ]);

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
        $validated = $request->validate([
            'agencedep' => 'required|different:agencedes|exists:agences,lieu',
            'agencedes' => 'required|exists:agences,lieu',
        ]);

        $acheminement = new Acheminement;
        $agencedep = DB::table('agences')->where('lieu', '=', $validated['agencedep'])->first();
        $agencedes = DB::table('agences')->where('lieu', '=', $validated['agencedes'])->first();
        $trajet = DB::table('trajets')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $transit = DB::table('transits')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();
        $parcour = DB::table('parcours')->where('id_agencedep', '=', $agencedep->id)->where('id_agencedes', '=', $agencedes->id)->first();

        if (!$trajet || !$transit || !$parcour) {
            return redirect()->back()->withInput()->withErrors([
                'agencedes' => 'Créez d’abord le trajet, le transit et le parcours entre ces agences.',
            ]);
        }

        $acheminement->trajet_id = $trajet->id;
        $acheminement->transit_id = $transit->id;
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