<?php

namespace App\Http\Controllers\DamaanadShaqaale;

use App\Http\Controllers\Controller;
use App\Models\DamaanadShaqaale;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;
class SearchDamaanadShaqaaleController extends Controller
{
    //

    public function search(Request $request){


        $query=$request->input("query");

        $Damaanads=collect();
        if ($query) {
            $Damaanads = DamaanadShaqaale::where("MagacaDamiinka", "LIKE", "%$query%")
                ->orWhere("MagacaShaqaalaha", "LIKE", "%$query%")
                ->orWhere("CompanyName", "LIKE", "%$query%")
                ->orWhere("MagacaMatalahaShirkadda", "LIKE", "%$query%")
                ->get();
        }
        

       // dd($kaarsearch);




        return view("admin.DamaanadShaqaale.damaanadShaqaaleSearch", compact("Damaanads", "query"));



    }

    public function SearchResults(Request $request, $id){

        $damaanad =DamaanadShaqaale::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.DamaanadShaqaale', compact('damaanad'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaDamaanadShaqaale' .'  '. $damaanad->CompanyName . '.pdf');


    }
}
