<?php

namespace App\Http\Controllers\hashiis;

use App\Models\Hashiis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;


class HashiisSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $Hashiiissearch=collect();
        if ($query) {
            $Hashiiissearch = Hashiis::where("darafkaKoowaad", "LIKE", "%$query%")
                ->orWhere("darafkalabaad", "LIKE", "%$query%")
                ->get();
        }
        

       // dd($kaarsearch);




        return view("admin.Hashiis.HashiisSearch", compact("Hashiiissearch", "query"));



    }

    public function SearchResults(Request $request, $id){

        $hashiis =Hashiis::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.hashiis', compact('hashiis'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaHashiiska' .'  '. $hashiis->darafkaKoowaad . '.pdf');


    }
}
