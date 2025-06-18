<?php

namespace App\Http\Controllers\Houses;

use App\Models\Houses;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class HousesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $Houses = Houses::orderBy("id","desc")->paginate(5);

        return view("admin.Houses.index", compact("Houses"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.Houses.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation-ka
        $request->validate([
            "Tix"=>'required|numeric|min:0',
            'BuyerName' => 'required|string|max:255',
            'AddressBuyer' => 'required|string|max:255',
            'DocumentBuyer' => 'required|string|max:255',
            'ImageBuyer' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneBuyer' => 'required|string',

            'SellerName' => 'required|string|max:255',
            'AddressSeller' => 'required|string|max:255',
            'DocumentSeller' => 'required|string|max:255',
            'ImageSeller' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneSeller' => 'required|string',

            'AdressGuriga' => 'required|string|max:255',

            'laanta' => 'nullable|string|max:255',
            'Description' => 'nullable|string|max:255',
            'Degmada' => 'nullable|string|max:255',
            'width' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'Area'=>'nullable|numeric|min:0',
            'QiimahaGuriga' => 'required|numeric|min:0',
            "LacagtiiAfsomali"=>"required|",

            'qolalka'=>'required',
            'suuliyaasha'=>'required',
            'jikooyinka'=>'required',
         'Deyr' => 'required|in:Yes,No',

            'Superlogo'=>'nullable',

            
            'east'=>'nullable|string',
            
            'north'=>'nullable|string',
            'west'=>'nullable|string',
            'south'=>'nullable|string',



            

            'oneWitnessName' => 'required|string|max:255',
            'oneWitnessPhone' => 'required|string',
            'oneWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'oneWitnessAddress'=>'nullable|string',
            'oneWitnessDocument'=>'nullable|string',

            'twoWitnessName' => 'nullable|string|max:255',
            'twoWitnessPhone' => 'nullable|string',
            'twoWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'twoWitnessAddress'=>'nullable|string',
            'twoWitnessDocument'=>'nullable|string',

            'threeWitnessName'=>'nullable|string|max:255',
            'threeWitnessPhone' => 'nullable|string',
            'threeWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'threeWitnessAddress'=>'nullable|string',
            'threeWitnessDocument'=>'nullable|string',

            'fourWitnessName'=>'nullable|string|max:255',
            'fourWitnessPhone' => 'nullable|string',
            'fourWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'fourWitnessAddress'=>'nullable|string',
            'fourWitnessDocument'=>'nullable|string',

            'fiveWitnessName'=>'nullable|string|max:255',
            'fiveWitnessPhone' => 'nullable|string',
            'fiveWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'fiveWitnessAddress'=>'nullable|string',
            'fiveWitnessDocument'=>'nullable|string',



            'QiimahaNootaayada' => 'required|numeric|min:0',
            'DateNotaayoHouses' => 'required|date',
        ]);

        // Abuurista Record cusub
        $house = new Houses();
        $house->Tix = $request->Tix;
        $house->BuyerName = $request->BuyerName;
        $house->AddressBuyer = $request->AddressBuyer;
        $house->DocumentBuyer = $request->DocumentBuyer;
        $house->PhoneBuyer = $request->PhoneBuyer;

        $house->SellerName = $request->SellerName;
        $house->AddressSeller = $request->AddressSeller;
        $house->DocumentSeller = $request->DocumentSeller;
        $house->PhoneSeller = $request->PhoneSeller;

        $house->AdressGuriga = $request->AdressGuriga;
        $house->laanta = $request->laanta;
        $house->Description = $request->Description;
        $house->Degmada = $request->Degmada;
        $house->width = $request->width;
        $house->length = $request->length;
        $house->Area = $request->width * $request->length;

        $house->QiimahaGuriga = $request->QiimahaGuriga;
        $house->LacagtiiAfsomali = $request->LacagtiiAfsomali;

        $house->east = $request->east;
        $house->north = $request->north;
        $house->west = $request->west;
        $house->south= $request->south;


        $house->qolalka = $request->qolalka;
        $house->suuliyaasha = $request->suuliyaasha;
        $house->jikooyinka = $request->jikooyinka;
        $house->Deyr = $request->Deyr;
        $house->Superlogo = $request->Superlogo;


       
        $house->oneWitnessName = $request->oneWitnessName;
        $house->oneWitnessPhone = $request->oneWitnessPhone;
        $house->oneWitnessAddress = $request->oneWitnessAddress;
        $house->oneWitnessDocument = $request->oneWitnessDocument;


        $house->twoWitnessName = $request->twoWitnessName;
        $house->twoWitnessPhone = $request->twoWitnessPhone;
        $house->twoWitnessAddress = $request->twoWitnessAddress;
        $house->twoWitnessDocument = $request->twoWitnessDocument;


        $house->threeWitnessName = $request->threeWitnessName;
        $house->threeWitnessPhone = $request->threeWitnessPhone;
        $house->threeWitnessAddress = $request->threeWitnessAddress;
        $house->threeWitnessDocument = $request->threeWitnessDocument;

        $house->fourWitnessName = $request->fourWitnessName;
        $house->fourWitnessPhone = $request->fourWitnessPhone;
        $house->fourWitnessAddress = $request->fourWitnessAddress;
        $house->fourWitnessDocument = $request->fourWitnessDocument;

        $house->fiveWitnessName = $request->fiveWitnessName;
        $house->fiveWitnessPhone = $request->fiveWitnessPhone;
        $house->fiveWitnessAddress = $request->fiveWitnessAddress;
        $house->fiveWitnessDocument= $request->fiveWitnessDocument;




        $house->QiimahaNootaayada = $request->QiimahaNootaayada;
        $house->DateNotaayoHouses= $request->DateNotaayoHouses;



        // Maareynta Sawirrada
         // Maareynta Sawirrada
         if ($request->hasFile('ImageBuyer')) {
            $house->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $house->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $house->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $house->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $house->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $house->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }


        if ($request->hasFile('fiveWitnessImage')) {
            $house->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }



        // Save record-ka
        $house->save();

        return redirect()->route("admin.Houses.index")->with('success', 'Houses added successfully!');
    }

    // Function-ka Kaydinta Sawirrada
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
        $house = Houses::find($id);

        return view("admin.Houses.edit", compact("house"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validation-ka
        $request->validate([
            "Tix"=>'required|numeric|min:0',
            'BuyerName' => 'required|string|max:255',
            'AddressBuyer' => 'required|string|max:255',
            'DocumentBuyer' => 'required|string|max:255',
            'ImageBuyer' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneBuyer' => 'required|string',
    
            'SellerName' => 'required|string|max:255',
            'AddressSeller' => 'required|string|max:255',
            'DocumentSeller' => 'required|string|max:255',
            'ImageSeller' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneSeller' => 'required|string',
    
           
            'AdressGuriga' => 'required|string|max:255',
            'laanta' => 'nullable|string|max:255',
            'Description' => 'nullable|string|max:255',
            'Degmada' => 'nullable|string|max:255',
            'width' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'Area'=>'nullable|numeric|min:0',
            'QiimahaGuriga' => 'required|numeric|min:0',
            "LacagtiiAfsomali"=>"required|",

            'qolalka'=>'required',
            'suuliyaasha'=>'required',
            'jikooyinka'=>'required',
         'Deyr' => 'required|in:Yes,No',

            'Superlogo'=>'nullable',

            
            'east'=>'nullable|string',
            
            'north'=>'nullable|string',
            'west'=>'nullable|string',
            'south'=>'nullable|string',


            'oneWitnessName' => 'required|string|max:255',
            'oneWitnessPhone' => 'required|string',
            'oneWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'oneWitnessAddress'=>'nullable|string',
            'oneWitnessDocument'=>'nullable|string',

            'twoWitnessName' => 'nullable|string|max:255',
            'twoWitnessPhone' => 'nullable|string',
            'twoWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'twoWitnessAddress'=>'nullable|string',
            'twoWitnessDocument'=>'nullable|string',

            'threeWitnessName'=>'nullable|string|max:255',
            'threeWitnessPhone' => 'nullable|string',
            'threeWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'threeWitnessAddress'=>'nullable|string',
            'threeWitnessDocument'=>'nullable|string',

            'fourWitnessName'=>'nullable|string|max:255',
            'fourWitnessPhone' => 'nullable|string',
            'fourWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'fourWitnessAddress'=>'nullable|string',
            'fourWitnessDocument'=>'nullable|string',

            'fiveWitnessName'=>'nullable|string|max:255',
            'fiveWitnessPhone' => 'nullable|string',
            'fiveWitnessImage' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'fiveWitnessAddress'=>'nullable|string',
            'fiveWitnessDocument'=>'nullable|string',
    
            'QiimahaNootaayada' => 'required|numeric|min:0',
            'DateNotaayoHouses' => 'required|date',
        ]);
    
        // Hel Record-ka hore
        $house = Houses::findOrFail($id);

        // Ku kaydi faylka public/assets/images/folder
        $house->Tix = $request->Tix;
        // Cusbooneysii xogta
        $house->BuyerName = $request->BuyerName;
        $house->AddressBuyer = $request->AddressBuyer;
        $house->DocumentBuyer = $request->DocumentBuyer;
        $house->PhoneBuyer = $request->PhoneBuyer;
    
        $house->SellerName = $request->SellerName;
        $house->AddressSeller = $request->AddressSeller;
        $house->DocumentSeller = $request->DocumentSeller;
        $house->PhoneSeller = $request->PhoneSeller;
    
        $house->AdressGuriga = $request->AdressGuriga;
        $house->laanta = $request->laanta;
        $house->Description = $request->Description;
        $house->Degmada = $request->Degmada;
        $house->width = $request->width;
        $house->length = $request->length;
        $house->Area = $request->width * $request->length;
    
        $house->QiimahaGuriga = $request->QiimahaGuriga;
        $house->LacagtiiAfsomali = $request->LacagtiiAfsomali;

        
        $house->east = $request->east;
        $house->north = $request->north;
        $house->west = $request->west;
        $house->south= $request->south;
    
        $house->qolalka = $request->qolalka;
        $house->suuliyaasha = $request->suuliyaasha;
        $house->jikooyinka = $request->jikooyinka;
        $house->Deyr = $request->Deyr;
        $house->Superlogo = $request->Superlogo;
    
        $house->oneWitnessName = $request->oneWitnessName;
        $house->oneWitnessPhone = $request->oneWitnessPhone;
        $house->oneWitnessAddress = $request->oneWitnessAddress;
        $house->oneWitnessDocument = $request->oneWitnessDocument;


        $house->twoWitnessName = $request->twoWitnessName;
        $house->twoWitnessPhone = $request->twoWitnessPhone;
        $house->twoWitnessAddress = $request->twoWitnessAddress;
        $house->twoWitnessDocument = $request->twoWitnessDocument;


        $house->threeWitnessName = $request->threeWitnessName;
        $house->threeWitnessPhone = $request->threeWitnessPhone;
        $house->threeWitnessAddress = $request->threeWitnessAddress;
        $house->threeWitnessDocument = $request->threeWitnessDocument;

        $house->fourWitnessName = $request->fourWitnessName;
        $house->fourWitnessPhone = $request->fourWitnessPhone;
        $house->fourWitnessAddress = $request->fourWitnessAddress;
        $house->fourWitnessDocument = $request->fourWitnessDocument;

        $house->fiveWitnessName = $request->fiveWitnessName;
        $house->fiveWitnessPhone = $request->fiveWitnessPhone;
        $house->fiveWitnessAddress = $request->fiveWitnessAddress;
        $house->fiveWitnessDocument= $request->fiveWitnessDocument;
    
        $house->QiimahaNootaayada = $request->QiimahaNootaayada;
        $house->DateNotaayoHouses = $request->DateNotaayoHouses;
    
        // Maareynta Sawirrada
          // Maareynta Sawirrada (Haddii cusub la soo geliyo, kii hore waa la tirayaa)
          if ($request->hasFile('ImageBuyer')) {
            $this->deleteImage($house->ImageBuyer);
            $house->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $this->deleteImage($house->ImageSeller);
            $house->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($house->oneWitnessImage);
            $house->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($house->twoWitnessImage);
            $house->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($house->threeWitnessImage);
            $house->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($house->fourWitnessImage);
            $house->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }
    
        // Save record-ka
        $house->save();
    
        return redirect()->route("admin.Houses.index")->with('success', 'House updated successfully!');
    
       // return redirect()->route("admin.Houses.index")->with('success', 'House updated successfully!');
    }
    
    // Function-ka Kaydinta Sawirrada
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

        $house = Houses::findOrFail($id);
    
        // Tirtir Sawirrada haddii ay jiraan
        if ($house->ImageBuyer && file_exists(public_path($house->ImageBuyer))) {
            unlink(public_path($house->ImageBuyer));
        }
    
        if ($house->ImageSeller && file_exists(public_path($house->ImageSeller))) {
            unlink(public_path($house->ImageSeller));
        }
    
        if ($house->oneWitnessImage && file_exists(public_path($house->oneWitnessImage))) {
            unlink(public_path($house->oneWitnessImage));
        }
    
        if ($house->twoWitnessImage && file_exists(public_path($house->twoWitnessImage))) {
            unlink(public_path($house->twoWitnessImage));
        }
    
        if ($house->threeWitnessImage && file_exists(public_path($house->threeWitnessImage))) {
            unlink(public_path($house->threeWitnessImage));
        }

        if ($house->fourWitnessImage && file_exists(public_path($house->fourWitnessImage))) {
            unlink(public_path($house->fourWitnessImage));
        }

        if ($house->fiveWitnessImage && file_exists(public_path($house->fiveWitnessImage))) {
            unlink(public_path($house->fiveWitnessImage));
        }
    
        // Tirtir xogta record-ka database-ka
        $house->delete();
    
        // Ku celin fariinta guusha
        return redirect()->route("admin.Houses.index")->with('success', 'Houses deleted successfully!');
    }

    public function Document(Request $request, $id){
        $house = Houses::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Guri', compact('house'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaGuriga' .'  '. $house->BuyerName . '.pdf');

    }
}
