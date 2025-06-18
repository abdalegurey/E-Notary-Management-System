<?php

namespace App\Http\Controllers\Earth;

use App\Models\Earth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EarthDashboardController extends Controller
{
    //

    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryEarth= Earth::whereDate('DateNotaayoEarth', $date)->sum('QiimahaNootaayada');
        $dailyNotayoEarthCount = Earth::whereDate('DateNotaayoEarth', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryEarth=  Earth::whereBetween('DateNotaayoEarth', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoEarthCount = Earth::whereBetween('DateNotaayoEarth', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryEarth=  Earth::whereBetween('DateNotaayoEarth', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoEarthCount = Earth::whereBetween('DateNotaayoEarth', [$startDate, $endDate])->count();

        return view("admin.Earth.EarhDashboard", compact("dailyIncomeNotaryEarth", "dailyNotayoEarthCount", "monthlyincomeNotaryEarth", "monthlyNotayoEarthCount","yearlyincomeNotaryEarth","yearlyNotayoEarthCount"));

    }
}
