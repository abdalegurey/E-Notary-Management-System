<?php

namespace App\Http\Controllers\Suberlogo;

use App\Models\Suberloogo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class SuberlogoSearchController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $subers=collect();
        if($query){
            $subers=Suberloogo::where("ownerName","LIKE","%$query%")
           
            ->get();
    
        }

       // dd($subers);




        return view("admin.Suberloogo.SuberlogoSearch", compact("subers", "query"));



    }

    public function SearchResults(Request $request, $id){

        $suber = Suberloogo::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.suberlogo', compact('suber'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaSuberloogo' .'  '. $suber->ownerName . '.pdf');


    }
}
