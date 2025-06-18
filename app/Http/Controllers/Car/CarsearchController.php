<?php

namespace App\Http\Controllers\Car;

use App\Models\Car;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class CarsearchController extends Controller
{
    //

    public function Search(Request $request){

        $query=$request->input("query");

        $carsearch=collect();
        if($query){
            $carsearch=Car::where("BuyerName","LIKE","%$query%")->get();
    
        }

     

        return view("admin.car.carsearch", compact("carsearch","query"));
        
      
    
      
        
    }


    public function SearchResults(Request $request, $id){

        $car = car::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Gaari', compact('car'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaGaariga' .'  '. $car->BuyerName . '.pdf');


    }
}
