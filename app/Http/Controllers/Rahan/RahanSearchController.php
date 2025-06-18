<?php

namespace App\Http\Controllers\Rahan;

use App\Models\Rahan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class RahanSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $Rahans=collect();
        if($query){
            $Rahans=Rahan::where("darafkaKoowaad","LIKE","%$query%")
            ->orWhere("MatalahaDarafkalabaad", "LIKE", "%$query%")
            ->orWhere("MatalahaDarafkaKowaad", "LIKE", "%$query%")

            ->get();
    
        }

       // dd($kaarsearch);




        return view("admin.Rahan.RahanSearch", compact("Rahans", "query"));



    }

    public function SearchResults(Request $request, $id){

        $rahan = Rahan::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.rahan', compact('rahan'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaKaarka' .'  '. $rahan->darafkaKoowaad  . '.pdf');


    }
    
}
