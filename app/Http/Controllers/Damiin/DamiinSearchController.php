<?php

namespace App\Http\Controllers\Damiin;

use App\Models\Damiin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class DamiinSearchController extends Controller
{
    //

    
    public function Search(Request $request){

        $query=$request->input("query");

        $damiins=collect();
        if($query){
            $damiins=Damiin::where("DamiinName","LIKE","%$query%")->get();
    
        }

     

        return view("admin.Damiin.damiinsearch", compact("damiins","query"));
        
      
    
      
        
    }


    public function SearchResults(Request $request, $id){

        $damiin = Damiin::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Damaanad', compact('damiin'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaDamaanadda' .'  '. $damiin->DamiinName . '.pdf');


    }
}
