<?php

namespace App\Http\Controllers\Houses;

use App\Models\Houses;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HousesDashboardController extends Controller
{
    //

      public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryHouse= Houses::whereDate('DateNotaayoHouses', $date)->sum('QiimahaNootaayada');
        $dailyNotayoHouseCount = Houses::whereDate('DateNotaayoHouses', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryHouse=  Houses::whereBetween('DateNotaayoHouses', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoHouseCount = Houses::whereBetween('DateNotaayoHouses', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryHouse=  Houses::whereBetween('DateNotaayoHouses', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoHouseCount = Houses::whereBetween('DateNotaayoHouses', [$startDate, $endDate])->count();

        return view("admin.Houses.houseDashboard", compact("dailyIncomeNotaryHouse", "dailyNotayoHouseCount", "monthlyNotayoHouseCount", "monthlyincomeNotaryHouse","yearlyincomeNotaryHouse","yearlyNotayoHouseCount"));

    }
}
