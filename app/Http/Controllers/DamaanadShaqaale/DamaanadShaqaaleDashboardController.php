<?php

namespace App\Http\Controllers\DamaanadShaqaale;

use Illuminate\Http\Request;
use App\Models\DamaanadShaqaale;
use App\Http\Controllers\Controller;

class DamaanadShaqaaleDashboardController extends Controller
{
    //

    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryDamaanad= DamaanadShaqaale::whereDate('DateNotaayoDamaanad', $date)->sum('QiimahaNootaayada');
        $dailyNotayoDamaanadCount = DamaanadShaqaale::whereDate('DateNotaayoDamaanad', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryDamaanad= DamaanadShaqaale::whereBetween('DateNotaayoDamaanad', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoDamaanadCount = DamaanadShaqaale::whereBetween('DateNotaayoDamaanad', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryDamaanad=  DamaanadShaqaale::whereBetween('DateNotaayoDamaanad', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoDamaanadCount =DamaanadShaqaale::whereBetween('DateNotaayoDamaanad', [$startDate, $endDate])->count();

        return view("admin.DamaanadShaqaale.DamanadShaqaaleDashboard", compact("dailyIncomeNotaryDamaanad", "dailyNotayoDamaanadCount", "monthlyincomeNotaryDamaanad", "monthlyNotayoDamaanadCount","yearlyincomeNotaryDamaanad","yearlyNotayoDamaanadCount"));

    }
}
