<?php

namespace App\Http\Controllers\Earth;

use App\Models\Earth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class EarthSearchController extends Controller
{
    //
    public function search(Request $request){


        $query=$request->input("query");

        $earthsearch=collect();
        if($query){
            $earthsearch=Earth::where("BuyerName","LIKE","%$query%")->get();
    
        }




        return view("admin.Earth.earthsearch", compact("earthsearch", "query"));



    }

    public function SearchResults(Request $request, $id){

        $earth = Earth::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Dhul', compact('earth'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaDhulka' .'  '. $earth->BuyerName . '.pdf');


    }
}
