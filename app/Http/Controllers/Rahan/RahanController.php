<?php

namespace App\Http\Controllers\Rahan;

use App\Models\Rahan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class RahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $rahans = Rahan::orderBy("id","desc")->paginate(5);

      

        return view("admin.Rahan.index", compact("rahans"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.Rahan.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "darafkaKoowaad" => "required|string",
           
            "MatalahaDarafkaKowaad" => "required|string",
            "TitlekaMatalahaDarafkaKowaad" => "nullable|string",
            "sawirkaTitlekaMatalahaDarafkoowaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            
          
            "MatalahaDarafkalabaad" => "required|string",
            "TitlekaMatalahaDarafkalabaad" => "nullable|string",
            "sawirkaTitlekaMatalahaDarafkalabaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "QiimahaMaalgelinta"=>"required",
            "address"=>"required",
            "NoocaHantida"=>"required",
            "MeeshAyKuYaallaan"=>"required",
            "Cabbirkeeda"=>"required",
            "GuriNumber"=>"required",
            "Mulkiyadda"=>"required",
            "QiimahaDhismaha"=>"required",
           
        "QiimahaNootaayada" => "required|numeric",
        "DateNotaayoRahan" => "required|date",
        ]);

        $rahan = new Rahan();
        $rahan->Tix = $request->Tix;
        $rahan->darafkaKoowaad = $request->darafkaKoowaad;
        $rahan->MatalahaDarafkaKowaad = $request->MatalahaDarafkaKowaad;
        $rahan->TitlekaMatalahaDarafkaKowaad = $request->TitlekaMatalahaDarafkaKowaad;
      
        $rahan->MatalahaDarafkalabaad = $request->MatalahaDarafkalabaad;
        $rahan->TitlekaMatalahaDarafkalabaad = $request->TitlekaMatalahaDarafkalabaad;
       

        $rahan->QiimahaMaalgelinta = $request->QiimahaMaalgelinta;
        $rahan->address = $request->address;
        $rahan->NoocaHantida = $request->NoocaHantida;
        $rahan->MeeshAyKuYaallaan = $request->MeeshAyKuYaallaan;
        $rahan->Cabbirkeeda = $request->Cabbirkeeda;
        $rahan->GuriNumber = $request->GuriNumber;
        $rahan->Mulkiyadda = $request->Mulkiyadda;
        $rahan->QiimahaDhismaha = $request->QiimahaDhismaha;
        $rahan->QiimahaNootaayada = $request->QiimahaNootaayada;
        $rahan->DateNotaayoRahan = $request->DateNotaayoRahan;

        if ($request->hasFile('sawirkaTitlekaMatalahaDarafkoowaad')) {
            $rahan->sawirkaTitlekaMatalahaDarafkoowaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkoowaad'), 'buyers');
        }
    
        if ($request->hasFile('sawirkaTitlekaMatalahaDarafkalabaad')) {
            $rahan->sawirkaTitlekaMatalahaDarafkalabaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkalabaad'), 'sellers');
        }
        $rahan->save();
        return redirect()->route("admin.Rahan.index")->with("success", "Rahan saved successfully");


    }

    private function saveImage($file, $folder)
{
    $fileName = time() . '_' . $file->getClientOriginalName();
    $filePath = 'assets/images/' . $folder;

    // Ku kaydi faylka public/assets/images/folder
    $file->move(public_path($filePath), $fileName);

    // Waddada Faylka la keydiyay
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
        $rahan = Rahan::find($id);
        return view("admin.Rahan.edit", compact("rahan"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "darafkaKoowaad" => "required|string",
           
            "MatalahaDarafkaKowaad" => "required|string",
            "TitlekaMatalahaDarafkaKowaad" => "nullable|string",
            "sawirkaTitlekaMatalahaDarafkoowaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            
          
            "MatalahaDarafkalabaad" => "required|string",
            "TitlekaMatalahaDarafkalabaad" => "nullable|string",
            "sawirkaTitlekaMatalahaDarafkalabaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "QiimahaMaalgelinta"=>"required",
            "address"=>"required",
            "NoocaHantida"=>"required",
            "MeeshAyKuYaallaan"=>"required",
            "Cabbirkeeda"=>"required",
            "GuriNumber"=>"required",
            "Mulkiyadda"=>"required",
            "QiimahaDhismaha"=>"required",
           
        "QiimahaNootaayada" => "required|numeric",
        "DateNotaayoRahan" => "required|date",
        ]);

        $rahan = Rahan::find($id);
        $rahan->Tix = $request->Tix;
        $rahan->darafkaKoowaad = $request->darafkaKoowaad;
        $rahan->MatalahaDarafkaKowaad = $request->MatalahaDarafkaKowaad;
        $rahan->TitlekaMatalahaDarafkaKowaad = $request->TitlekaMatalahaDarafkaKowaad;
      
        $rahan->MatalahaDarafkalabaad = $request->MatalahaDarafkalabaad;
        $rahan->TitlekaMatalahaDarafkalabaad = $request->TitlekaMatalahaDarafkalabaad;
       

        $rahan->QiimahaMaalgelinta = $request->QiimahaMaalgelinta;
        $rahan->address = $request->address;
        $rahan->NoocaHantida = $request->NoocaHantida;
        $rahan->MeeshAyKuYaallaan = $request->MeeshAyKuYaallaan;
        $rahan->Cabbirkeeda = $request->Cabbirkeeda;
        $rahan->GuriNumber = $request->GuriNumber;
        $rahan->Mulkiyadda = $request->Mulkiyadda;
        $rahan->QiimahaDhismaha = $request->QiimahaDhismaha;
        $rahan->QiimahaNootaayada = $request->QiimahaNootaayada;
        $rahan->DateNotaayoRahan = $request->DateNotaayoRahan;


        if ($request->hasFile('sawirkaTitlekaMatalahaDarafkoowaad')) {
            $this->deleteImage($rahan->sawirkaTitlekaMatalahaDarafkoowaad);
            $rahan->sawirkaTitlekaMatalahaDarafkoowaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkoowaad'), 'buyers');
        }

        if ($request->hasFile('sawirkaTitlekaMatalahaDarafkalabaad')) {
            $this->deleteImage($rahan->sawirkaTitlekaMatalahaDarafkalabaad);
            $rahan->sawirkaTitlekaMatalahaDarafkalabaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkalabaad'), 'sellers');
        }

        //dd($request->sawirkaTitlekaMatalahaDarafkalabaad);

        $rahan->save();
         return redirect()->route("admin.Rahan.index")->with("success", "Rahan updated successfully");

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

    private function deleteImage($filePath)
    {
        if ($filePath && file_exists(public_path($filePath))) {
            unlink(public_path($filePath));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

        
 $rahan = Rahan::findOrFail($id);
       

    
 // Tirtir Sawirrada haddii ay jiraan
 if ($rahan->sawirkaTitlekaMatalahaDarafkoowaad && file_exists(public_path($rahan->sawirkaTitlekaMatalahaDarafkoowaad))) {
     unlink(public_path($rahan->sawirkaTitlekaMatalahaDarafkoowaad));
 }

 if ($rahan->sawirkaTitlekaMatalahaDarafkalabaad && file_exists(public_path($rahan->sawirkaTitlekaMatalahaDarafkalabaad))) {
     unlink(public_path($rahan->sawirkaTitlekaMatalahaDarafkalabaad));
 }

 $rahan->delete();
 return redirect()->route("admin.Rahan.index")->with("success", "Rahan deleted successfully");
    }


    public function Document(Request $request, $id){
        $rahan = Rahan::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.rahan', compact('rahan'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaRahanta' .'  '. $rahan->darafkaKoowaad. '.pdf');

    }
}


