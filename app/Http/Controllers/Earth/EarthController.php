<?php

namespace App\Http\Controllers\Earth;

use App\Models\Earth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;


class EarthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $Earths = Earth::orderBy("id","desc")->paginate(5);

        return view("admin.Earth.index", compact("Earths"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.Earth.create");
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

            'AdressDhulka' => 'required|string|max:255',
            "laanta" => 'nullable|string|max:255',
            'Description' => 'nullable|string|max:255',
            'Degmada' => 'nullable|string|max:255',
            'width' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'Area'=>'nullable|numeric|min:0',
            'QiimahaDhulka' => 'required|numeric|min:0',
            "LacagtiiAfsomali"=>"required",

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
            'DateNotaayoEarth' => 'required|date',
        ]);

        // Abuurista Record cusub
        $earth = new earth();
        $earth->Tix = $request->Tix;
        $earth->BuyerName = $request->BuyerName;
        $earth->AddressBuyer = $request->AddressBuyer;
        $earth->DocumentBuyer = $request->DocumentBuyer;
        $earth->PhoneBuyer = $request->PhoneBuyer;

        $earth->SellerName = $request->SellerName;
        $earth->AddressSeller = $request->AddressSeller;
        $earth->DocumentSeller = $request->DocumentSeller;
        $earth->PhoneSeller = $request->PhoneSeller;

        $earth->AdressDhulka = $request->AdressDhulka;
          $earth->laanta = $request->laanta;
        $earth->Description = $request->Description;
        $earth->Degmada = $request->Degmada;
      
        $earth->width = $request->width;
        $earth->length = $request->length;
        $earth->Area = $request->width * $request->length;

        $earth->QiimahaDhulka = $request->QiimahaDhulka;
        $earth->LacagtiiAfsomali = $request->LacagtiiAfsomali;

        $earth->east = $request->east;
        $earth->north = $request->north;
        $earth->west = $request->west;
        $earth->south= $request->south;

       

        $earth->oneWitnessName = $request->oneWitnessName;
        $earth->oneWitnessPhone = $request->oneWitnessPhone;
        $earth->oneWitnessAddress = $request->oneWitnessAddress;
        $earth->oneWitnessDocument = $request->oneWitnessDocument;


        $earth->twoWitnessName = $request->twoWitnessName;
        $earth->twoWitnessPhone = $request->twoWitnessPhone;
        $earth->twoWitnessAddress = $request->twoWitnessAddress;
        $earth->twoWitnessDocument = $request->twoWitnessDocument;


        $earth->threeWitnessName = $request->threeWitnessName;
        $earth->threeWitnessPhone = $request->threeWitnessPhone;
        $earth->threeWitnessAddress = $request->threeWitnessAddress;
        $earth->threeWitnessDocument = $request->threeWitnessDocument;

        $earth->fourWitnessName = $request->fourWitnessName;
        $earth->fourWitnessPhone = $request->fourWitnessPhone;
        $earth->fourWitnessAddress = $request->fourWitnessAddress;
        $earth->fourWitnessDocument = $request->fourWitnessDocument;

        $earth->fiveWitnessName = $request->fiveWitnessName;
        $earth->fiveWitnessPhone = $request->fiveWitnessPhone;
        $earth->fiveWitnessAddress = $request->fiveWitnessAddress;
        $earth->fiveWitnessDocument= $request->fiveWitnessDocument;




        $earth->QiimahaNootaayada = $request->QiimahaNootaayada;
        $earth->DateNotaayoEarth= $request->DateNotaayoEarth;



        // Maareynta Sawirrada
        if ($request->hasFile('ImageBuyer')) {
            $earth->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $earth->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $earth->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $earth->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $earth->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $earth->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }


        if ($request->hasFile('fiveWitnessImage')) {
            $earth->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }

        



        // Save record-ka
        $earth->save();

        return redirect()->route("admin.Earth.index")->with('success', 'Earth added successfully!');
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
        $earth = Earth::find($id);

        return view("admin.Earth.edit", compact("earth"));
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
    
           
            'AdressDhulka' => 'required|string|max:255',
            "laanta" => 'nullable|string|max:255',
            'Description' => 'nullable|string|max:255',
            'Degmada' => 'nullable|string|max:255',
            'width' => 'required|numeric',
            'length' => 'required|numeric',
            'Area'=>'nullable|numeric',
            'QiimahaDhulka' => 'required|numeric|min:0',
            "LacagtiiAfsomali"=>"required",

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
            'DateNotaayoEarth' => 'required|date',
        ]);
    
        // Hel Record-ka hore
        $earth = Earth::findOrFail($id);
        $earth->Tix = $request->Tix;
        $earth->BuyerName = $request->BuyerName;
        $earth->AddressBuyer = $request->AddressBuyer;
        $earth->DocumentBuyer = $request->DocumentBuyer;
        $earth->PhoneBuyer = $request->PhoneBuyer;

        $earth->SellerName = $request->SellerName;
        $earth->AddressSeller = $request->AddressSeller;
        $earth->DocumentSeller = $request->DocumentSeller;
        $earth->PhoneSeller = $request->PhoneSeller;

        $earth->AdressDhulka = $request->AdressDhulka;
        $earth->laanta = $request->laanta;
        $earth->Description = $request->Description;
        $earth->Degmada = $request->Degmada;
        $earth->width = $request->width;
        $earth->length = $request->length;
        $earth->Area = $request->width * $request->length;

        $earth->QiimahaDhulka = $request->QiimahaDhulka;
        $earth->LacagtiiAfsomali = $request->LacagtiiAfsomali;

        $earth->east = $request->east;
        $earth->north = $request->north;
        $earth->west = $request->west;
        $earth->south = $request->south;

       

        $earth->oneWitnessName = $request->oneWitnessName;
        $earth->oneWitnessPhone = $request->oneWitnessPhone;
        $earth->oneWitnessAddress = $request->oneWitnessAddress;
        $earth->oneWitnessDocument = $request->oneWitnessDocument;


        $earth->twoWitnessName = $request->twoWitnessName;
        $earth->twoWitnessPhone = $request->twoWitnessPhone;
        $earth->twoWitnessAddress = $request->twoWitnessAddress;
        $earth->twoWitnessDocument = $request->twoWitnessDocument;


        $earth->threeWitnessName = $request->threeWitnessName;
        $earth->threeWitnessPhone = $request->threeWitnessPhone;
        $earth->threeWitnessAddress = $request->threeWitnessAddress;
        $earth->threeWitnessDocument = $request->threeWitnessDocument;

        $earth->fourWitnessName = $request->fourWitnessName;
        $earth->fourWitnessPhone = $request->fourWitnessPhone;
        $earth->fourWitnessAddress = $request->fourWitnessAddress;
        $earth->fourWitnessDocument = $request->fourWitnessDocument;

        $earth->fiveWitnessName = $request->fiveWitnessName;
        $earth->fiveWitnessPhone = $request->fiveWitnessPhone;
        $earth->fiveWitnessAddress = $request->fiveWitnessAddress;
        $earth->fiveWitnessDocument= $request->fiveWitnessDocument;




        $earth->QiimahaNootaayada = $request->QiimahaNootaayada;
        $earth->DateNotaayoEarth= $request->DateNotaayoEarth;
    
        // Maareynta Sawirrada (Haddii cusub la soo geliyo, kii hore waa la tirayaa)
        if ($request->hasFile('ImageBuyer')) {
            $this->deleteImage($earth->ImageBuyer);
            $earth->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $this->deleteImage($earth->ImageSeller);
            $earth->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($earth->oneWitnessImage);
            $earth->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($earth->twoWitnessImage);
            $earth->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($earth->threeWitnessImage);
            $earth->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($earth->fourWitnessImage);
            $earth->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($earth->fiveWitnessImage);
            $earth->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }
        // Save record-ka
        $earth->save();
        //dd($earth->BuyerName);
    
        return redirect()->route("admin.Earth.index")->with('success', 'Earth updated successfully!');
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

        $earth = Earth::findOrFail($id);
    
         // Tirtir Sawirrada haddii ay jiraan
         if ($earth->ImageBuyer && file_exists(public_path($earth->ImageBuyer))) {
            unlink(public_path($earth->ImageBuyer));
        }
    
        if ($earth->ImageSeller && file_exists(public_path($earth->ImageSeller))) {
            unlink(public_path($earth->ImageSeller));
        }
    
        if ($earth->oneWitnessImage && file_exists(public_path($earth->oneWitnessImage))) {
            unlink(public_path($earth->oneWitnessImage));
        }
    
        if ($earth->twoWitnessImage && file_exists(public_path($earth->twoWitnessImage))) {
            unlink(public_path($earth->twoWitnessImage));
        }
    
        if ($earth->threeWitnessImage && file_exists(public_path($earth->threeWitnessImage))) {
            unlink(public_path($earth->threeWitnessImage));
        }

        if ($earth->fourWitnessImage && file_exists(public_path($earth->fourWitnessImage))) {
            unlink(public_path($earth->fourWitnessImage));
        }

        if ($earth->fiveWitnessImage && file_exists(public_path($earth->fiveWitnessImage))) {
            unlink(public_path($earth->fiveWitnessImage));
        }
    
        // Tirtir xogta record-ka database-ka
        $earth->delete();
    
        // Ku celin fariinta guusha
        return redirect()->route("admin.Earth.index")->with('success', 'Earth deleted successfully!');
    }

    public function Document(Request $request, $id){

        $earth = Earth::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Dhul', compact('earth'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaDhul' .'  '. $earth->BuyerName . '.pdf');





    }

}
