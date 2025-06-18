<?php

namespace App\Http\Controllers\Suberlogo;

use App\Models\Suberloogo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SuberlogoDashboardController extends Controller
{
    //

    
    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotarysuberloogo= Suberloogo::whereDate('DateNotaayoSuberloogo', $date)->sum('QiimahaNootaayada');
        $dailyNotayoSuberloogoCount =Suberloogo::whereDate('DateNotaayoSuberloogo', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotarySuberloogo= Suberloogo::whereBetween('DateNotaayoSuberloogo', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoSuberloogoCount = Suberloogo::whereBetween('DateNotaayoSuberloogo', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotarySuberloogo= Suberloogo::whereBetween('DateNotaayoSuberloogo', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoSuberloogoCount = Suberloogo::whereBetween('DateNotaayoSuberloogo', [$startDate, $endDate])->count();

        return view("admin.Suberloogo.SuberlogoDashboard", compact("dailyIncomeNotarysuberloogo", "dailyNotayoSuberloogoCount", "monthlyincomeNotarySuberloogo", "monthlyNotayoSuberloogoCount","yearlyincomeNotarySuberloogo","yearlyNotayoSuberloogoCount"));

    }
}
