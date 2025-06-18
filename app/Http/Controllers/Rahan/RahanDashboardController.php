<?php

namespace App\Http\Controllers\Rahan;

use App\Models\Rahan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RahanDashboardController extends Controller
{
    //

    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryrahan= Rahan::whereDate('DateNotaayoRahan', $date)->sum('QiimahaNootaayada');
        $dailyNotayorahanCount =Rahan::whereDate('DateNotaayoRahan', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryRahan= Rahan::whereBetween('DateNotaayoRahan', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayorahanCount = Rahan::whereBetween('DateNotaayoRahan', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryRahan= Rahan::whereBetween('DateNotaayoRahan', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoRahanCount = Rahan::whereBetween('DateNotaayoRahan', [$startDate, $endDate])->count();

        return view("admin.Rahan.dashboardRahan", compact("dailyIncomeNotaryrahan", "dailyNotayorahanCount", "monthlyincomeNotaryRahan", "monthlyNotayorahanCount","yearlyincomeNotaryRahan","yearlyNotayoRahanCount"));

    }
}
