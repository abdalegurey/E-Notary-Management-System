<?php

namespace App\Http\Controllers\AkoonFurid;

use App\Models\AkoonFurid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class AkoonFuridSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $akoons=collect();
        if ($query) {
            $akoons = AkoonFurid::where("ShaqsigaLoofurayo", "LIKE", "%$query%")
                ->orWhere("MagacaAkoonkaLaguqorayo", "LIKE", "%$query%")
               
                ->get();
        }
        

       // dd($kaarsearch);




        return view("admin.AkoonFurid.akoonsearch", compact("akoons", "query"));



    }

    public function SearchResults(Request $request, $id){

        $akoon =AkoonFurid::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.akoon', compact('akoon'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaCodsigaAkoonfuridda' .'  '. $akoon->ShaqsigaLoofurayo. '.pdf');


    }
}
