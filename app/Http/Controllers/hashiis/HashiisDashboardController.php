<?php

namespace App\Http\Controllers\hashiis;

use App\Models\Hashiis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HashiisDashboardController extends Controller
{
    //
    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryHashiis= Hashiis::whereDate('DateNotaayoHashiis', $date)->sum('QiimahaNootaayada');
        $dailyNotayoHashiisCount = Hashiis::whereDate('DateNotaayoHashiis', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryHashiis=  Hashiis::whereBetween('DateNotaayoHashiis', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoHashiisCount = Hashiis::whereBetween('DateNotaayoHashiis', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryHashiis=  Hashiis::whereBetween('DateNotaayoHashiis', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoHashiisCount = Hashiis::whereBetween('DateNotaayoHashiis', [$startDate, $endDate])->count();

        return view("admin.Hashiis.HashiisDashboard", compact("dailyIncomeNotaryHashiis", "dailyNotayoHashiisCount", "monthlyincomeNotaryHashiis", "monthlyNotayoHashiisCount","yearlyincomeNotaryHashiis","yearlyNotayoHashiisCount"));

    }
}
