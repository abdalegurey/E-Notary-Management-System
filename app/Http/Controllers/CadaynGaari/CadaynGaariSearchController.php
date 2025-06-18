<?php

namespace App\Http\Controllers\CadaynGaari;

use App\Models\CadaynGaari;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class CadaynGaariSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $Cadayns=collect();
        if ($query) {
            $Cadayns =  CadaynGaari::where("name1", "LIKE", "%$query%")
                ->orWhere("name2", "LIKE", "%$query%")->get();
        }
        

       // dd($kaarsearch);




        return view("admin.CadaynGaari.cadaynGaariSearch", compact("Cadayns", "query"));



    }

    public function SearchResults(Request $request, $id){

        $cadayn= CadaynGaari::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.cadayngaari', compact('cadayn'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaCadaynGaari' .'  '. $cadayn->name1 . '.pdf');


    }
}
