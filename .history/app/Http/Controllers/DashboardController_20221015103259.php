<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //

    public function index(){
        if (Auth::user()->hasRole('user')) {
            $agences = Agence::all();
            return view('client.client')->with('agences', $agences);
    
        } elseif (Auth::user()->hasRole('responsable')) {
            return view('resp.dashboard');

        }elseif (Auth::user()->hasRole('admin')) {
            return view('dashboard');
    }
}
}
