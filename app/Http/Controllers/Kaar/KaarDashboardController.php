<?php

namespace App\Http\Controllers\Kaar;

use App\Models\Kaar;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KaarDashboardController extends Controller
{
    //
    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotarykaar= Kaar::whereDate('DateNotaayokaar', $date)->sum('QiimahaNootaayada');
        $dailyNotayoKaarCount = Kaar::whereDate('DateNotaayokaar', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryKaar=  Kaar::whereBetween('DateNotaayokaar', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoKaarCount = Kaar::whereBetween('DateNotaayokaar', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotarykaar=  Kaar::whereBetween('DateNotaayokaar', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoKaarCount = Kaar::whereBetween('DateNotaayokaar', [$startDate, $endDate])->count();

        return view("admin.kaar.kaarDashboard", compact("dailyIncomeNotarykaar", "dailyNotayoKaarCount", "monthlyincomeNotaryKaar", "monthlyNotayoKaarCount","yearlyincomeNotarykaar","yearlyNotayoKaarCount"));

    }
}
