<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnvoiController;
use App\Http\Controllers\PagesController;
use App\Models\Agence;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Routing\Route as RoutingRoute;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

    Route::get('/', function () {
        $agences = Agence::all();
        return view('client.client')->with('agences', $agences);
    });

    // Route::get('/testpdff', 'App\Http\Controllers\ClientController@manaoPDF');


    //client
    Route::get('/client', 'App\Http\Controllers\ClientController@client')->name('formulaire.client');
    Route::get('/clientmap', 'App\Http\Controllers\ClientController@client_map')->name('affichage.map');
    Route::post('/planacheminement', 'App\Http\Controllers\ClientController@afficher_resultat')->name('affichage.resultat');
    //client

    Route::get('/testpdf', function () {
        $pdf = Pdf::loadView('client.test');
        return $pdf->download('testresult.pdf');
    });

    Route::get('/generatepdf','App\Http\Controllers\DashboardController@manaoPDF');




Route::group(['middleware'=>['auth',]], function(){

    Route::get('/dashboard','App\Http\Controllers\DashboardController@index')->name('dashboard');
    
    Route::get('/topdf', 'App\Http\Controllers\PagesController@topdf');
    // Route::get('/dashboard','App\Http\Controllers\DashboardController@index')->name('dashboard');

    Route::get('/map', 'App\Http\Controllers\PagesController@map')->name('map');

    Route::get('/test','App\Http\Controllers\PagesController@andrana');

    Route::get('/voirplan', 'App\Http\Controllers\PagesController@voirplan')->name('voirplan');
    Route::post('/voirplan', 'App\Http\Controllers\PagesController@afficher')->name('affichage.plan');

    Route::get('/acheminement', 'App\Http\Controllers\PagesController@acheminement')->name('ajout.acheminement');
    Route::post('/acheminement', 'App\Http\Controllers\PagesController@acheminement_store')->name('acheminement.store');

    Route::get('/agences', 'App\Http\Controllers\PagesController@agence')->name('ajout.agence');
    Route::post('/agences', 'App\Http\Controllers\PagesController@agence_store')->name('agence.store');


    Route::get('/trajet', 'App\Http\Controllers\PagesController@trajet')->name('ajout.trajet');
    Route::post('/trajet', 'App\Http\Controllers\PagesController@trajet_store')->name('trajet.store');



    Route::get('/transit', 'App\Http\Controllers\PagesController@transit')->name('ajout.transit');
    Route::post('/transit', 'App\Http\Controllers\PagesController@transit_store')->name('transit.store');

    Route::get('/parcours', 'App\Http\Controllers\PagesController@parcours')->name('ajout.parcours');
    Route::post('/parcours', 'App\Http\Controllers\PagesController@parcours_store')->name('parcours.store');

    // Route::get('/dashboard', 'App\Http\Controllers\PagesController@retour')->name('responsable.dashboard');
    // modification

    Route::get('/modification', 'App\Http\Controllers\PagesController@modifier')->name('dashboard.modification');

    Route::get('/listagence', 'App\Http\Controllers\MenuController@agence')->name('list.agence');
    Route::post('editeragence', 'App\Http\Controllers\MenuController@editAgence')->name('edit.agence');

    Route::get('/temptrajet', 'App\Http\Controllers\MenuController@temptrajet')->name('list.temptrajet');
    Route::post('edittrajet', 'App\Http\Controllers\MenuController@editTrajet')->name('edit.trajet');


    Route::get('/edtransit', 'App\Http\Controllers\MenuController@edtransits')->name('list.edtransit');
    Route::post('edittransit', 'App\Http\Controllers\MenuController@editTransit')->name('edit.transit');

    Route::get('/editparcours', 'App\Http\Controllers\MenuController@editParcours')->name('list.parcours');
    // Route::post('editlieuparcours', 'App\Http\Controllers\MenuController@editLieu')->name('edit.parcours');

    // modification




});







require __DIR__.'/auth.php';


