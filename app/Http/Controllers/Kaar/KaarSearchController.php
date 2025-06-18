<?php

namespace App\Http\Controllers\Kaar;

use App\Models\Kaar;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class KaarSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $kaarsearch=collect();
        if($query){
            $kaarsearch=Kaar::where("BuyerName","LIKE","%$query%")
            ->orWhere("SellerName", "LIKE", "%$query%")
            ->get();
    
        }

       // dd($kaarsearch);




        return view("admin.kaar.kaarSearch", compact("kaarsearch", "query"));



    }

    public function SearchResults(Request $request, $id){

        $kaar = Kaar::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.kaar', compact('kaar'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaKaarka' .'  '. $kaar->BuyerName . '.pdf');


    }
}
