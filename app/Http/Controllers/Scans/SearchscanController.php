<?php

namespace App\Http\Controllers\Scans;

use App\Models\Scan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SearchscanController extends Controller
{
    //

    public function search(Request $request)
    {
        $query = $request->input("query");

        $Scans = collect();
        if ($query) {
            $Scans = Scan::where("name", "LIKE", "%$query%")->get();
        }

        return view("admin.Scan.SearchScan", compact("Scans", "query"));
    }
}
