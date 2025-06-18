<?php

namespace App\Http\Controllers\AkoonFurid;

use App\Models\AkoonFurid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AkoonFuridDashboardController extends Controller
{
    //

    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryAkoonfurid= AkoonFurid::whereDate('DateNotaayoAkoonFurid', $date)->sum('QiimahaNootaayada');
        $dailyNotayoAkoonfuridCount = AkoonFurid::whereDate('DateNotaayoAkoonFurid', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoEarth ', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryAkoonfurid= AkoonFurid::whereBetween('DateNotaayoAkoonFurid', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoAkoonfuridCount = AkoonFurid::whereBetween('DateNotaayoAkoonFurid', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryAkoonfurid=  AkoonFurid::whereBetween('DateNotaayoAkoonFurid', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoAkoonfuridCount =AkoonFurid::whereBetween('DateNotaayoAkoonFurid', [$startDate, $endDate])->count();

        return view("admin.AkoonFurid.AkoonfuridDashboard", compact("dailyIncomeNotaryAkoonfurid", "dailyNotayoAkoonfuridCount", "monthlyincomeNotaryAkoonfurid", "monthlyNotayoAkoonfuridCount","yearlyincomeNotaryAkoonfurid","yearlyNotayoAkoonfuridCount"));

    }
}
