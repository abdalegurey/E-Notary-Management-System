<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Car\CarDashboard;
use App\Http\Controllers\Car\CarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Kaar\KaarController;
use App\Http\Controllers\Scans\scanController;
use App\Http\Controllers\Earth\EarthController;
use App\Http\Controllers\Rahan\RahanController;
use App\Http\Controllers\CadaynGaari\CadaynGaari;
use App\Http\Controllers\Car\CarsearchController;
use App\Http\Controllers\Damiin\DamiinController;
use App\Http\Controllers\Houses\HousesController;
use App\Http\Controllers\hashiis\HashiisController;
use App\Http\Controllers\Kaar\KaarSearchController;
use App\Http\Controllers\Scans\SearchscanController;
use App\Http\Controllers\Cadayn\CadaynDhulController;
use App\Http\Controllers\Earth\EarthSearchController;
use App\Http\Controllers\Rahan\RahanSearchController;
use App\Http\Controllers\wakaalad\wakaaladController;
use App\Http\Controllers\Houses\HouseSearchController;
use App\Http\Controllers\Kaar\KaarDashboardController;
use App\Http\Controllers\Damiin\DamiinSearchController;
use App\Http\Controllers\Suberlogo\SuberlogoController;
use App\Http\Controllers\Earth\EarthDashboardController;
use App\Http\Controllers\Rahan\RahanDashboardController;
use App\Http\Controllers\AkoonFurid\AkoonfuridController;
use App\Http\Controllers\hashiis\HashiisSearchController;
use App\Http\Controllers\Damiin\DamiinDashboardController;
use App\Http\Controllers\Houses\HousesDashboardController;
use App\Http\Controllers\Cadayn\CadaynDhulSearchController;
use App\Http\Controllers\CadaynGaari\CadaynGaariController;
use App\Http\Controllers\wakaalad\wakaaladSearchController;
use App\Http\Controllers\hashiis\HashiisDashboardController;
use App\Http\Controllers\Suberlogo\SuberlogoSearchController;
use App\Http\Controllers\Cadayn\CadaynDhulDashboardController;
use App\Http\Controllers\wakaalad\wakaaladDashboardController;
use App\Http\Controllers\AkoonFurid\AkoonFuridSearchController;
use App\Http\Controllers\Suberlogo\SuberlogoDashboardController;
use App\Http\Controllers\CadaynGaari\CadaynGaariSearchController;
use App\Http\Controllers\AkoonFurid\AkoonFuridDashboardController;
use App\Http\Controllers\CadaynGaari\CadaynGaariDashboardController;
use App\Http\Controllers\DamaanadShaqaale\DamaanadShaqaaleController;
use App\Http\Controllers\DamaanadShaqaale\SearchDamaanadShaqaaleController;
use App\Http\Controllers\DamaanadShaqaale\DamaanadShaqaaleDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view("home");
})->name("home");

Route::get('/About', function () {
    return view("about");
})->name("about");

Route::get('/services', function () {
    return view("services");
})->name("services");

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');




    Route::prefix("admin")->name("admin.")->group( function(){

        //Dhulka
        Route::resource('Earth', EarthController::class);
        Route::get('Earth/Documenet/{id}',[EarthController::class, 'Document'])->name("Earth.Document");
        Route::get("Earths/Search", [EarthSearchController::class, "search"])->name("Earth.search");
        Route::get('Earths/search/pdf/{id}', [EarthSearchController::class, 'SearchResults'])->name('Earth.search.results');

        //Dhulka Dashboard
        Route::get('Earths/Dashboard',[EarthDashboardController::class, "index"])->name("Earth.dashboard");

   
        
        
        //Guri
        Route::resource('Houses', HousesController::class);
        Route::get('Houses/Documenet/{id}',[HousesController::class, 'Document'])->name("Houses.Document");
        Route::get("House/Search", [HouseSearchController::class, "search"])->name("Houses.search");
        Route::get('House/search/pdf/{id}', [HouseSearchController::class, 'SearchResults'])->name('Houses.search.results');

        //Guri Dashboard
        Route::get('HousesStatus/Dashboard',[HousesDashboardController::class, "index"])->name("Houses.dashboard");









        //Car
        Route::resource('cars', CarController::class);
       Route::get('cars/Documenet/{id}',[CarController::class, 'Document'])->name("Document");

        //carsearch
    Route::get('Cars/search', [CarsearchController::class, 'Search'])->name('Cars.search');
    Route::get('Cars/search/pdf/{id}', [CarsearchController::class, 'SearchResults'])->name('Cars.search.results');
    //cardashboard
    Route::get('Cars/Dshboard',[CarDashboard::class, "index"])->name("Cars.dashboard");





    //wakaalad
    Route::resource('Wakaalad', wakaaladController::class);
    Route::get('Wakaalad/Documenet/{id}',[wakaaladController::class, 'Document'])->name("Wakaalad.Document");

    //wakaaladsearch
    Route::get('wakaalad/search', [wakaaladSearchController::class, "search"])->name("Wakaalads.search");
    Route::get('wakaalad/search/pdf/{id}', [wakaaladSearchController::class, 'SearchResults'])->name('Wakaalad.search.results');

    //wakaaladdashboard
    Route::get('wakaalad/Dshboard',[wakaaladDashboardController::class, "index"])->name("Wakaalads.dashboard");


    //damiinka

    Route::resource('Damiinka', DamiinController::class);
    Route::get('Damiinka/Documenet/{id}',[DamiinController::class, 'Document'])->name("Damiin.Document");

    //damiinsearch
    Route::get('damiin/search', [DamiinSearchController::class, "search"])->name("Damiin.search");
    Route::get('damiin/search/pdf/{id}', [DamiinSearchController::class, 'SearchResults'])->name('Damiin.search.results');

    //damiin Dahsboard

    Route::get('damiin/Dshboard',[DamiinDashboardController::class, "index"])->name("Damiin.dashboard");


    //xogta kaar

    Route::resource('kaar', KaarController::class);
    Route::get('kaar/Documenet/{id}',[KaarController::class, 'Document'])->name("Kaar.Document");

    //kaar saerch
    Route::get('Kaar/search', [KaarSearchController::class, "search"])->name("Kaar.search");
    Route::get('Kaar/search/pdf/{id}', [KaarSearchController::class, 'SearchResults'])->name('Kaar.search.results');

    //kaar dashboard
     Route::get('Kaar/Dashboard',[KaarDashboardController::class, "index"])->name("Kaar.dashboard");

     //Hashiis

     Route::resource('Hashiis', HashiisController::class);
     Route::get('Hashiis/Documenet/{id}',[HashiisController::class, 'Document'])->name("Hashiis.Document");

     //hashiis search

     Route::get('hashiis/search', [HashiisSearchController::class, "search"])->name("Hashiis.search");
     Route::get('hashiis/search/pdf/{id}', [HashiisSearchController::class, 'SearchResults'])->name('Hashiis.search.results');

     //hashiis dashboard
     Route::get('hashiis/Dashboard',[HashiisDashboardController::class, "index"])->name("Hashiis.dashboard");

     //rahan

     Route::resource('Rahan', RahanController::class);
     Route::get('Rahan/Documenet/{id}',[RahanController::class, 'Document'])->name("Rahan.Document");

     //Rahan Search

     Route::get('rahan/search', [RahanSearchController::class, "search"])->name("Rahan.search");

     Route::get('rahan/search/pdf/{id}', [RahanSearchController::class, 'SearchResults'])->name('Rahan.search.results');

     //dashboard

     Route::get('rahan/Dashboard',[RahanDashboardController::class, "index"])->name("Rahan.dashboard");

     //Damaanad Shaqaale

     Route::resource('DamaanadShaqaale', DamaanadShaqaaleController ::class);
     Route::get('DamaanadShaqaale/Documenet/{id}',[DamaanadShaqaaleController::class, 'Document'])->name("DamaanadShaqaale.Document");


     //searchDamaanad
     Route::get('damaanadShaqaale/search', [SearchDamaanadShaqaaleController::class, "search"])->name("DamaanadShaqaale.search");
     Route::get('damaanadShaqaale/search/pdf/{id}', [SearchDamaanadShaqaaleController::class, 'SearchResults'])->name('DamaanadShaqaale.search.results');

     //Dashboard

     Route::get('damaanadShaqaale/Dashboard',[DamaanadShaqaaleDashboardController::class, "index"])->name("DamaanadShaqaale.dashboard");

    


     //AkoonFurid

     Route::resource('CodsiAkoonFurid', AkoonfuridController::class);
     Route::get('CodsiAkoonFurid/Documenet/{id}',[AkoonfuridController::class, 'Document'])->name("CodsiAkoonFurid.Document");

     //Akoonfurid search

     Route::get('codsiAkoonFurid/search', [AkoonFuridSearchController::class, "search"])->name("CodsiAkoonFurid.search");
     Route::get('codsiAkoonFurid/search/pdf/{id}', [AkoonFuridSearchController::class, 'SearchResults'])->name('CodsiAkoonFurid.search.results');


     //dashboard
     Route::get('codsiAkoonFurid/Dashboard',[AkoonFuridDashboardController::class, "index"])->name("CodsiAkoonFurid.dashboard");

     


    
     //Suberlogo
     Route::resource('Suberlogo', SuberlogoController::class);
     Route::get('Suberlogo/Documenet/{id}',[SuberlogoController::class, 'Document'])->name("Suberlogo.Document");

     //Suberlogo search

     Route::get('suberlogo/search', [SuberlogoSearchController::class, "search"])->name("Suberlogo.search");
     Route::get('suberlogo/search/pdf/{id}', [SuberlogoSearchController::class, 'SearchResults'])->name('Suberlogo.search.results');

     //dashboard

     Route::get('suberlogo/Dashboard',[SuberlogoDashboardController::class, "index"])->name("Suberlogo.dashboard");

     //Cadayn Dhul

     Route::resource('CadaynDhul', CadaynDhulController::class);
     Route::get('CadaynDhul/Documenet/{id}',[CadaynDhulController::class, 'Document'])->name("CadaynDhul.Document");

     //CadaynDhul Search

     Route::get('cadaynDhul/search', [CadaynDhulSearchController ::class, "search"])->name("cadaynDhul.search");
     Route::get('cadayn/search/pdf/{id}', [CadaynDhulSearchController::class, 'SearchResults'])->name('cadaynDhul.search.results');



Route::get('cadaynDhul/Dashboard',[CadaynDhulDashboardController::class, "index"])->name("cadaynDhul.dashboard");

//CadaynGaari

Route::resource('CadaynGaari', CadaynGaariController::class);
Route::get('CadaynGaari/Documenet/{id}',[CadaynGaariController ::class, 'Document'])->name("CadaynGaari.Document");

//Cadayn Gaari Search

Route::get('cadaynGaari/search', [CadaynGaariSearchController::class, "search"])->name("CadaynGaari.search");
Route::get('cadaynGaari/search/pdf/{id}', [CadaynGaariSearchController::class, 'SearchResults'])->name('CadaynGaari.search.results');


Route::get('cadaynGaari/Dashboard',[CadaynGaariDashboardController ::class, "index"])->name("CadaynGaari.dashboard");

//scan

Route::resource('scan', scanController::class);

//Route::get('scan/Documenet/{id}',[scanController::class, 'Document'])->name("scan.Document");

Route::get('Scan/search', [SearchscanController::class, "search"])->name("scan.search");














     





     
     



     









    


    });
});

require __DIR__.'/auth.php';
