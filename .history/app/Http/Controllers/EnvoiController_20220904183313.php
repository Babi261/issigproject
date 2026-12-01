<?php

namespace App\Http\Controllers;

use App\Models\Envoi;
use Illuminate\Http\Request;

class EnvoiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $envois = Envoi::all();
        return view('envois.index')->with('envois', $envois);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Envoi  $envoi
     * @return \Illuminate\Http\Response
     */
    public function show(Envoi $envoi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Envoi  $envoi
     * @return \Illuminate\Http\Response
     */
    public function edit(Envoi $envoi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Envoi  $envoi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Envoi $envoi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Envoi  $envoi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Envoi $envoi)
    {
        //
    }
}
