<?php

namespace App\Http\Controllers\Damiin;

use App\Models\Damiin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class DamiinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $damiins = Damiin::orderBy("id","desc")->paginate(5);

        return view("admin.Damiin.index", compact("damiins"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view("admin.Damiin.create");

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "Tix"=>'required|numeric|min:0',
            'DamiinName' => 'required|string|max:255',
            'DamiinPhone' => 'required',
            "Aqoonsi"=>"required",
            "NoocaAqoonsiga"=>"required",
            "Address"=>"nullable",
            "xaafadda"=>"nullable",
            "City"=>"required",
            "image"=>"nullable|image|mimes:jpeg,png,jpg,gif|max:2048",

            "MacmiilName"=>"required",
            "BankName"=>"required",
            "NoocaMaalgelinta"=>"required",
            "shaygaMuraabaxada"=>"nullable",
            "price"=>"required",
            "LacagtiiAfsomali"=>"required",
           
            "HaftadaBishii"=>"required",
            "MuddadaMaalgelintaLaguBixinayo"=>"required",
            "QiimahaNootaayada"=>"required",
            "DateNotaayoDamiinka"=>"required|date",

        ]);

        $damiin = new Damiin();
        $damiin->Tix = $request->Tix;
    
        // Update Xogta Text-ka
        $damiin->DamiinName = $request->DamiinName;
        $damiin->DamiinPhone = $request->DamiinPhone;
        $damiin->NoocaAqoonsiga = $request->NoocaAqoonsiga;
        $damiin->Aqoonsi = $request->Aqoonsi;
        
        $damiin->Address = $request->Address;

        $damiin->City = $request->City;
        $damiin->xaafadda = $request->xaafadda;
       
        $damiin->MacmiilName= $request->MacmiilName;
        $damiin->BankName = $request->BankName;
        $damiin->NoocaMaalgelinta = $request->NoocaMaalgelinta;
        $damiin->shaygaMuraabaxada = $request->shaygaMuraabaxada;
        $damiin->price = $request->price;
        $damiin->LacagtiiAfsomali = $request->LacagtiiAfsomali;
    
        $damiin->HaftadaBishii = $request->HaftadaBishii;
        $damiin->MuddadaMaalgelintaLaguBixinayo = $request->MuddadaMaalgelintaLaguBixinayo;
        $damiin->QiimahaNootaayada = $request->QiimahaNootaayada;
        $damiin->DateNotaayoDamiinka = $request->DateNotaayoDamiinka;
        if ($request->hasFile('image')) {
            $damiin->image = $this->saveImage($request->file('image'), 'Damiin');
        }

        $damiin->save();
        return redirect()->route("admin.Damiinka.index")->with("success", "Damiin Added Successfully");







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
        $damiin = Damiin::find($id);

        return view("admin.Damiin.edit", compact("damiin"));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $request->validate([
            "Tix"=>'required|numeric|min:0',
            'DamiinName' => 'required|string|max:255',
            'DamiinPhone' => 'required',
            "NoocaAqoonsiga"=>"required",
            "Aqoonsi"=>"required",

            "Address"=>"nullable",
            "xaafadda"=>"nullable",
            "City"=>"required",
            "image"=>"nullable|image|mimes:jpeg,png,jpg,gif|max:2048",

            "MacmiilName"=>"required",
            "BankName"=>"required",
            "NoocaMaalgelinta"=>"required",
            "shaygaMuraabaxada"=>"nullable",
            "price"=>"required",
            "LacagtiiAfsomali"=>"required",
          
            "HaftadaBishii"=>"required",
            "MuddadaMaalgelintaLaguBixinayo"=>"required",
            "QiimahaNootaayada"=>"required",
            "DateNotaayoDamiinka"=>"required|date",

        ]);

        $damiin = Damiin::find($id);
        $damiin->Tix = $request->Tix;

        $damiin->DamiinName = $request->DamiinName;
        $damiin->DamiinPhone = $request->DamiinPhone;
        $damiin->NoocaAqoonsiga = $request->NoocaAqoonsiga;
        $damiin->Aqoonsi = $request->Aqoonsi;
        $damiin->Address = $request->Address;
        $damiin->City = $request->City;
        $damiin->xaafadda = $request->xaafadda;
       
        $damiin->MacmiilName= $request->MacmiilName;
        $damiin->BankName = $request->BankName;
        $damiin->NoocaMaalgelinta = $request->NoocaMaalgelinta;
        $damiin->shaygaMuraabaxada = $request->shaygaMuraabaxada;
        $damiin->price = $request->price;
        $damiin->LacagtiiAfsomali = $request->LacagtiiAfsomali;
     
        $damiin->HaftadaBishii = $request->HaftadaBishii;
        $damiin->MuddadaMaalgelintaLaguBixinayo = $request->MuddadaMaalgelintaLaguBixinayo;
        $damiin->QiimahaNootaayada = $request->QiimahaNootaayada;
        $damiin->DateNotaayoDamiinka = $request->DateNotaayoDamiinka;
        if ($request->hasFile('image')) {
            $damiin->image = $this->saveImage($request->file('image'), 'Damiin');
        }

        $damiin->save();
        return redirect()->route("admin.Damiinka.index")->with("success", "Damiin Updated Successfully");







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
        $damiin = Damiin::find($id);
        $damiin->delete();

        return redirect()->route("admin.Damiinka.index")->with("success", "Damiin Deleted Successfully");




    }


    public function Document(Request $request, $id){
        $damiin = Damiin::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Damaanad', compact('damiin'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaDamaanadda' .'  '. $damiin->DamiinName . '.pdf');

    }
}
