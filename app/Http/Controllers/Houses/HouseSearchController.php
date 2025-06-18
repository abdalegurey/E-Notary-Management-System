<?php

namespace App\Http\Controllers\Houses;

use App\Models\Houses;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class HouseSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $housesearch=collect();
        if($query){
            $housesearch=Houses::where("BuyerName","LIKE","%$query%")->get();
    
        }

      //  dd($query);




        return view("admin.Houses.housesearch", compact("housesearch", "query"));



    }

    public function SearchResults(Request $request, $id){

        $house = Houses::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Guri', compact('house'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaGuriga' .'  '. $house->BuyerName . '.pdf');


    }
}
