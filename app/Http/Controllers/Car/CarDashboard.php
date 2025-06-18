<?php

namespace App\Http\Controllers\Car;

use App\Models\Car;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CarDashboard extends Controller
{
    //

    public function index(){

        //daily Report
        $date = now()->toDateString();
        $dailyIncomeNotaryCar= Car::whereDate('DateNotaayoCar', $date)->sum('QiimahaNootaayada');
        $dailyNotayoCarCount = Car::whereDate('DateNotaayoCar', $date)->count();

       // $icnomeCarNotary= Car::whereDate('DateNotaayoCar', $date)->sum('QiimahaNootaayada');


        //Monthly Report
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();


        $monthlyincomeNotaryCar=  Car::whereBetween('DateNotaayoCar', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $monthlyNotayoCarCount = Car::whereBetween('DateNotaayoCar', [$startDate, $endDate])->count();





        //Yearly Report

        $year = now()->year;
        $startDate = now()->startOfYear();
        $endDate = now()->endOfYear();
        $yearlyincomeNotaryCar=  Car::whereBetween('DateNotaayoCar', [$startDate, $endDate])->sum('QiimahaNootaayada');
        $yearlyNotayoCarCount = Car::whereBetween('DateNotaayoCar', [$startDate, $endDate])->count();

        return view("admin.car.CarDashboard", compact("dailyNotayoCarCount", "dailyIncomeNotaryCar", "monthlyNotayoCarCount", "monthlyincomeNotaryCar","yearlyNotayoCarCount","yearlyincomeNotaryCar"));

    }
}
