<?php

namespace App\Http\Controllers\CadaynGaari;

use App\Models\CadaynGaari;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CadaynGaariDashboardController extends Controller
{
    //


    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryCadaynGaari= CadaynGaari::whereDate('DateNotaayoCadayn', $date)->sum('QiimahaNootaayada');
        $dailyNotayoCadaynGaariCount = CadaynGaari::whereDate('DateNotaayoCadayn', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoCadayn', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryCadaynGaari=  CadaynGaari::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoCadaynGaariCount = CadaynGaari::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryCadaynGaari=  CadaynGaari::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoCadaynGaariCount = CadaynGaari::whereBetween('DateNotaayoCadayn', [$startDate, $endDate])->count();

        return view("admin.CadaynGaari.CadaynGaariDashboard",compact("dailyIncomeNotaryCadaynGaari", "dailyNotayoCadaynGaariCount", "monthlyincomeNotaryCadaynGaari", "monthlyNotayoCadaynGaariCount","yearlyincomeNotaryCadaynGaari","yearlyNotayoCadaynGaariCount") );

    }







}
