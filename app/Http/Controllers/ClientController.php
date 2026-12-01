<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Acheminement;
use App\Models\Parcour;
use App\Services\DispatchSchedule;
use Carbon\CarbonImmutable;
use IntlDateFormatter;
use Illuminate\Http\Request;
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

    }



    public function client_map () {
        $agences = Agence::query()->get(['lieu', 'dirpm', 'lat', 'long', 'contact']);
        $regions = $agences->groupBy('dirpm');

        return view('client.map', [
            'latitude' => $agences->pluck('lat')->implode(','),
            'longitude' => $agences->pluck('long')->implode(','),
            'contact' => $agences->pluck('contact')->implode(','),
            'lieux' => $agences->pluck('lieu')->implode(','),
            'dirpmtana' => $regions->get('Antananarivo', collect()),
            'dirpmjanga' => $regions->get('Mahajanga', collect()),
            'dirpmdiego' => $regions->get('Antsiranana', collect()),
            'dirpmtamatave' => $regions->get('Toamasina', collect()),
            'dirpmfianarantsoa' => $regions->get('Fianarantsoa', collect()),
            'dirpmtoliara' => $regions->get('Toliara', collect()),
        ]);
    }
    public function client () {
        $agences = Agence::all();
        return view('client.client')->with('agences', $agences);
    }

    public function afficher_resultat (Request $request) {

        $request->validate([
            'typecourrier' => 'required|in:colis,lettreRapida,lettreOrdinaire,lettreRecommande,autreObjet,sps',
            'agencedep' => 'required|different:agencedes|exists:agences,lieu',
            'agencedes' => 'required|exists:agences,lieu',
            'datedep' => 'required|date'
        ]);
        
        $fmt = new IntlDateFormatter('FR',
        IntlDateFormatter::FULL, 
        IntlDateFormatter::FULL);
        $fmt->setPattern('EEEE d LLLL');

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

        // dd($datededepart);

        return view('client.resultat')->with('acheminements', $acheminements)->with('parcours',$parcours)->with('datelivs', $datelivs)->with('datedep', $datededep)->with('datedepart',$datededepart)->with('typecourrier', $typecourrier)->with('latitude', $latitude)->with('longitude', $longitude)->with('contact', $contact_agence)->with('lieux', $agence_lieu);


    }
}
