<?php

namespace App\Http\Controllers\Damiin;

use App\Models\Damiin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DamiinDashboardController extends Controller
{
    //
    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotarydamiin= Damiin::whereDate('DateNotaayoDamiinka', $date)->sum('QiimahaNootaayada');
        $dailyNotayodamiinCount = Damiin::whereDate('DateNotaayoDamiinka', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryDamiin=  Damiin::whereBetween('DateNotaayoDamiinka', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoDamiin = Damiin::whereBetween('DateNotaayoDamiinka', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryDamiin=  Damiin::whereBetween('DateNotaayoDamiinka', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoDamiin = Damiin::whereBetween('DateNotaayoDamiinka', [$startDate, $endDate])->count();

        return view("admin.Damiin.DamiinDashboard", compact("dailyIncomeNotarydamiin", "dailyNotayodamiinCount", "monthlyincomeNotaryDamiin", "monthlyNotayoDamiin","yearlyNotayoDamiin","yearlyincomeNotaryDamiin"));

    }
}
