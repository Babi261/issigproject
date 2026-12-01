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

        $request->validate([
            'id' => ['required', 'exists:agences,id'],
            'lieu' => ['required', 'string', 'max:255'],
            'dirpm' => ['required', 'in:Antananarivo,Mahajanga,Toamasina,Antsiranana,Toliara,Fianarantsoa'],
            'moyen' => ['required', 'array', 'min:1'],
            'moyen.*' => ['required', 'in:Voiture (Paositra),Voiture (taxi-brousse),Moto,Maritime'],
            'codepostal' => ['required', 'string', 'max:20'],
            'freq' => ['required', 'integer', 'between:0,5'],
            'contact' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $moyen = array_values(array_unique(array_filter(array_map(
            'trim',
            explode(',', implode(',', $request->input('moyen')))
        ))));
        $agence = Agence::findOrFail($request->id);
        $agence->lieu = $request->lieu;
        $agence->dirpm = $request->dirpm;
        $agence->moyen = json_encode($moyen);
        $agence->codepostal = $request->codepostal;
        $agence->contact = $request->contact;
        $agence->email = $request->email;
        $agence->frequence = $request->freq;
        $agence->description = $request->description;
        $agence->update();

        return redirect()->route('list.agence')->with('status', 'Modification agence : '. $agence->lieu .' réussie avec succès');
    }

    public function temptrajet () {
        $temptrajets = Trajet::all();
        $agences = Agence::all();
        return view('resp.crud.temptrajet')->with('temptrajets',  $temptrajets)->with('agences', $agences);
    }

    public function editTrajet (Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'exists:trajets,id'],
            'distance' => ['required', 'integer', 'min:0'],
            'temptrajet' => ['required', 'integer', 'min:0'],
        ]);

        $trajet = Trajet::findOrFail($validated['id']);
        $trajet->distance = $validated['distance'];
        $trajet->temptrajet = $validated['temptrajet'];
        $trajet->update();
        return redirect('/temptrajet')->with('status', 'Modification trajet : [ '. $trajet->agencedepot->lieu .' - '. $trajet->agencedestination->lieu .' ] réussie avec succès');

    }

    public function edtransits () {
        $transits = Transit::all();
        return view('resp.crud.transit')->with('transits', $transits);
    }

    public function editTransit (Request $request) {

        $validated = $request->validate([
            'id' => ['required', 'exists:transits,id'],
            'agencedep' => ['required', 'different:agencedes', 'exists:agences,id'],
            'agencedes' => ['required', 'exists:agences,id'],
            'moyendep' => ['nullable', 'string', 'max:255'],
            'lieutransit1' => ['nullable', 'string', 'max:255'],
            'moyen1' => ['nullable', 'string', 'max:255'],
            'lieutransit2' => ['nullable', 'string', 'max:255'],
            'moyen2' => ['nullable', 'string', 'max:255'],
            'lieutransit3' => ['nullable', 'string', 'max:255'],
            'moyen3' => ['nullable', 'string', 'max:255'],
            'lieutransit4' => ['nullable', 'string', 'max:255'],
            'moyen4' => ['nullable', 'string', 'max:255'],
        ]);

        $transits = Transit::findOrFail($validated['id']);
        $transits->id_agencedep = $validated['agencedep'];
        $transits->moyendep = $validated['moyendep'] ?? null;
        $transits->id_agencedes = $validated['agencedes'];

        $transits->lieutransit1 = $validated['lieutransit1'] ?? null;
        $transits->moyen1 = $validated['moyen1'] ?? null;

        $transits->lieutransit2 = $validated['lieutransit2'] ?? null;
        $transits->moyen2 = $validated['moyen2'] ?? null;

        $transits->lieutransit3 = $validated['lieutransit3'] ?? null;
        $transits->moyen3 = $validated['moyen3'] ?? null;

        $transits->lieutransit4 = $validated['lieutransit4'] ?? null;
        $transits->moyen4 = $validated['moyen4'] ?? null;

        $transits->update();

        return redirect('/edtransit')->with('status', 'Modification transit : [ '. $transits->agencedep->lieu .' - '. $transits->agencedes->lieu .' ] réussie avec succès');
    }


    public function editParcours () {
        $parcours = Parcour::all();
        return view('resp.crud.parcours')->with('parcours', $parcours);

    }

    public function editLieu (Request $request) {
        $request->validate([
            'id' => ['required', 'exists:parcours,id'],
            'agencedep' => ['required', 'exists:agences,id'],
            'agencedes' => ['required', 'different:agencedep', 'exists:agences,id'],
            'transit' => ['required', 'array', 'min:1'],
            'transit.*' => ['required', 'string', 'max:255'],
        ]);

        $parcours = Parcour::findOrFail($request->id);
        $parcours->id_agencedep = $request->agencedep;
        $parcours->id_agencedes = $request->agencedes;
        $parcours->trajet = json_encode($request->transit);
        $parcours->update();
        return redirect()->route('list.parcours')->with('status', 'Modification du parcours enregistrée.');
    }
}
