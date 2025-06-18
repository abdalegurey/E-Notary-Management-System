<?php

namespace App\Http\Controllers\wakaalad;

use App\Models\Wakaalad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class wakaaladDashboardController extends Controller
{
    //

    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotarywakaalad= Wakaalad::whereDate('DateNotaayoWakaalad', $date)->sum('QiimahaNootaayad');
        $dailyNotayoWakaaladCount = Wakaalad::whereDate('DateNotaayoWakaalad', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotarywakaalad=  Wakaalad::whereBetween('DateNotaayoWakaalad', [$startDate, $endDate])->sum('QiimahaNootaayad');
        $monthlyNotayoWakaalad = Wakaalad::whereBetween('DateNotaayoWakaalad', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryWakaalad=  Wakaalad::whereBetween('DateNotaayoWakaalad', [$startDate, $endDate])->sum('QiimahaNootaayad');
        $yearlyNotayoWakaalad = Wakaalad::whereBetween('DateNotaayoWakaalad', [$startDate, $endDate])->count();

        return view("admin.wakaalad.wakaaladDashboard", compact("dailyIncomeNotarywakaalad", "dailyNotayoWakaaladCount", "monthlyincomeNotarywakaalad", "monthlyNotayoWakaalad","yearlyNotayoWakaalad","yearlyincomeNotaryWakaalad"));

    }
}
