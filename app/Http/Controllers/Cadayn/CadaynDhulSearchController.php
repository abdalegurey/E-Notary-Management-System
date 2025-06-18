<?php

namespace App\Http\Controllers\Cadayn;

use App\Models\CadaynDhul;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class CadaynDhulSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $Cadayns=collect();
        if ($query) {
            $Cadayns =  CadaynDhul::where("name1", "LIKE", "%$query%")
                ->orWhere("name2", "LIKE", "%$query%")->get();
        }
        

       // dd($kaarsearch);




        return view("admin.CadaynDhul.CadaynDhulSearch", compact("Cadayns", "query"));



    }

    public function SearchResults(Request $request, $id){

        $cadayn= CadaynDhul::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.CadaynDhul', compact('cadayn'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaCdaynDhul' .'  '. $cadayn->name1 . '.pdf');


    }
}
