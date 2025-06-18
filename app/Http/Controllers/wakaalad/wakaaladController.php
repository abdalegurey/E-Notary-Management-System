<?php

namespace App\Http\Controllers\wakaalad;

use App\Models\Wakaalad;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class wakaaladController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $wakaalads = Wakaalad::orderBy("id","desc")->paginate(5);

        return view("admin.wakaalad.index", compact("wakaalads"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.wakaalad.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $request->validate([
            "Tix"=>'required|numeric|min:0',
            "MagacaWakiishaha" => 'required|string|max:255',
            "NumberkaWakiishaha" => "required",
            "sawirkaWakiishaha" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
        
            "MagacaWakiilka" => "required|string|max:255",
            "NumberkaWakiilka" => "required",
            "LacagtiiAfsomali"=>"required",
            "sawirkaWakiilka" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            'Type'=>'required',

        
            "BankName" => "required|string|max:255",
            "price" => "required|numeric",
            "QiimahaNootaayada" => "required|numeric",
            "DateNotaayoWakaalad" => "required|date",
        ]);
        

        $wakaalad = new Wakaalad();
        $wakaalad->Tix = $request->Tix;

        $wakaalad->MagacaWakiishaha = $request->MagacaWakiishaha;
        $wakaalad->NumberkaWakiishaha = $request->NumberkaWakiishaha;
       
        $wakaalad->MagacaWakiilka = $request->MagacaWakiilka;
        $wakaalad->NumberkaWakiilka = $request->NumberkaWakiilka;
        $wakaalad->Type = $request->Type;
       
        $wakaalad->BankName = $request->BankName;
        $wakaalad->price = $request->price;
        $wakaalad->LacagtiiAfsomali= $request->LacagtiiAfsomali;
        $wakaalad->QiimahaNootaayada = $request->QiimahaNootaayada;
        $wakaalad->DateNotaayoWakaalad = $request->DateNotaayoWakaalad;


        if ($request->hasFile('sawirkaWakiishaha')) {
            $wakaalad->sawirkaWakiishaha = $this->saveImage($request->file('sawirkaWakiishaha'), 'wakaalad');
        }
        
        if ($request->hasFile('sawirkaWakiilka')) {
            $wakaalad->sawirkaWakiilka = $this->saveImage($request->file('sawirkaWakiilka'), 'wakaalad');
        }
        
        $wakaalad->save();
        return redirect()->route("admin.Wakaalad.index")->with("success", "Wakaalad saved successfully");



    }

    private function saveImage($file, $folder)
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = 'assets/images/' . $folder;
    
        $file->move(public_path($filePath), $fileName);
    
        return $filePath . '/' . $fileName;
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

        $wakaalad = Wakaalad::findOrFail($id);
        return view("admin.wakaalad.edit", compact("wakaalad"));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $request->validate([
            "Tix"=>'required|numeric|min:0',
            "MagacaWakiishaha" => 'required|string|max:255',
            "NumberkaWakiishaha" => "required",
            "sawirkaWakiishaha" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
        
            "MagacaWakiilka" => "required|string|max:255",
            "NumberkaWakiilka" => "required",
            "sawirkaWakiilka" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            'Type'=>'required',
        
            "BankName" => "required|string|max:255",
            "price" => "required|numeric",
            "LacagtiiAfsomali"=>"required",
            "QiimahaNootaayada" => "required|numeric",
            "DateNotaayoWakaalad" => "required|date",
        ]);
        
        $wakaalad = Wakaalad::findOrFail($id);
        $wakaalad->Tix = $request->Tix;

        $wakaalad->MagacaWakiishaha = $request->MagacaWakiishaha;
        $wakaalad->NumberkaWakiishaha = $request->NumberkaWakiishaha;
       
        $wakaalad->MagacaWakiilka = $request->MagacaWakiilka;
        $wakaalad->NumberkaWakiilka = $request->NumberkaWakiilka;
        $wakaalad->Type = $request->Type;
       
        $wakaalad->BankName = $request->BankName;
        $wakaalad->price = $request->price;
        $wakaalad->LacagtiiAfsomali= $request->LacagtiiAfsomali;
        $wakaalad->QiimahaNootaayada = $request->QiimahaNootaayada;
        $wakaalad->DateNotaayoWakaalad = $request->DateNotaayoWakaalad;


        if ($request->hasFile('sawirkaWakiishaha')) {
            $wakaalad->sawirkaWakiishaha = $this->saveImage($request->file('sawirkaWakiishaha'), 'wakaalad');
        }
        
        if ($request->hasFile('sawirkaWakiilka')) {
            $wakaalad->sawirkaWakiilka = $this->saveImage($request->file('sawirkaWakiilka'), 'wakaalad');
        }


        $wakaalad->save();

        return redirect()->route("admin.Wakaalad.index")->with("success", "Wakaalad updated successfully");


    }

    private function updateImage($file, $folder)
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = 'assets/images/' . $folder;
    
        // Ku kaydi faylka public/assets/images/folder
        $file->move(public_path($filePath), $fileName);
    
        // Waddada Faylka la keydiyay
        return $filePath . '/' . $fileName;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

        $wakaalad = Wakaalad::findOrFail($id);
        $wakaalad->delete();
        return redirect()->route("admin.Wakaalad.index")->with("success", "Wakaalad deleted successfully");
    }

    public function Document(Request $request, $id){
        $wakaalad = Wakaalad::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.wakaalad', compact('wakaalad'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaWakaaladda' .'  '. $wakaalad->BuyerName . '.pdf');

    }
}
