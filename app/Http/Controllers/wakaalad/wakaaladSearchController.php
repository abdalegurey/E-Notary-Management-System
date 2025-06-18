<?php

namespace App\Http\Controllers\wakaalad;

use App\Models\Wakaalad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class wakaaladSearchController extends Controller
{
    //

    public function search(Request $request){


        $query = $request->input("query");

        $wakaalads = collect(); // Initialize an empty collection
        if ($query) {
            $wakaalads = Wakaalad::where("MagacaWakiishaha", "LIKE", "%$query%")
                ->orWhere("MagacaWakiilka", "LIKE", "%$query%")
                ->get();
        }
        

      //  dd($query);




        return view("admin.wakaalad.searchwakaalad", compact("wakaalads", "query"));



    }

    public function SearchResults(Request $request, $id){

        $wakaalad = Wakaalad::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.wakaalad', compact('wakaalad'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaWakaalad' .'  '. $wakaalad->BuyerName . '.pdf');


    }
}
