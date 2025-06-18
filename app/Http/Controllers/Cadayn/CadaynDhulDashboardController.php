<?php

namespace App\Http\Controllers\Cadayn;

use App\Models\CadaynDhul;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CadaynDhulDashboardController extends Controller
{
     public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryCadaynDhul= CadaynDhul::whereDate('DateNotaayoCadayn', $date)->sum('QiimahaNootaayada');
        $dailyNotayoCadaynDhulCount = CadaynDhul::whereDate('DateNotaayoCadayn', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoCadayn', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryCadaynDhul=  CadaynDhul::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoCadaynDhulCount = CadaynDhul::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryCadaynDhul=  CadaynDhul::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoCadaynDhulCount = CadaynDhul::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->count();

        return view("admin.CadaynDhul.CadaynDhulDashboard",compact("dailyIncomeNotaryCadaynDhul", "dailyNotayoCadaynDhulCount", "monthlyincomeNotaryCadaynDhul", "monthlyNotayoCadaynDhulCount","yearlyincomeNotaryCadaynDhul","yearlyNotayoCadaynDhulCount") );

    }


}
