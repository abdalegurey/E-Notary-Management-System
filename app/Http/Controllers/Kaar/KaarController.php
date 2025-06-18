<?php

namespace App\Http\Controllers\Kaar;

use App\Models\Kaar;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class KaarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $kaars = Kaar::orderBy("id","desc")->paginate(5);

        return view("admin.kaar.index", compact("kaars"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.kaar.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $request->validate([
            "Tix"=>'required|numeric|min:0',
            'BuyerName' => 'required|string|max:255',
         
            'ImageBuyer' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneBuyer' => 'required|string',
            

            'SellerName' => 'required|string|max:255',
        
            'ImageSeller' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
           
            "shirkaddaKaarka"=>"required",
            "NoocaKeydka"=>"required",
           
            "shirkaddaKaarNumber"=>"required",
            "shirkaddaKaarAddress"=>"required",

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
            



            'QiimahaNootaayada' => 'required|min:0',
            'DateNotaayokaar' => 'required|date',
        ]);

        $kaar = new Kaar();
        $kaar->Tix = $request->Tix;
        $kaar->BuyerName = $request->BuyerName;
        $kaar->PhoneBuyer = $request->PhoneBuyer;
        $kaar->SellerName = $request->SellerName;
     
       
        $kaar->shirkaddaKaarka = $request->shirkaddaKaarka;
        $kaar->shirkaddaKaarNumber = $request->shirkaddaKaarNumber;
        $kaar->shirkaddaKaarAddress = $request->shirkaddaKaarAddress;
        $kaar->NoocaKeydka = $request->NoocaKeydka;


        
        $kaar->oneWitnessName = $request->oneWitnessName;
        $kaar->oneWitnessPhone = $request->oneWitnessPhone;
        $kaar->oneWitnessAddress = $request->oneWitnessAddress;
        $kaar->oneWitnessDocument = $request->oneWitnessDocument;


        $kaar->twoWitnessName = $request->twoWitnessName;
        $kaar->twoWitnessPhone = $request->twoWitnessPhone;
        $kaar->twoWitnessAddress = $request->twoWitnessAddress;
        $kaar->twoWitnessDocument = $request->twoWitnessDocument;


        $kaar->threeWitnessName = $request->threeWitnessName;
        $kaar->threeWitnessPhone = $request->threeWitnessPhone;
        $kaar->threeWitnessAddress = $request->threeWitnessAddress;
        $kaar->threeWitnessDocument = $request->threeWitnessDocument;

        $kaar->fourWitnessName = $request->fourWitnessName;
        $kaar->fourWitnessPhone = $request->fourWitnessPhone;
        $kaar->fourWitnessAddress = $request->fourWitnessAddress;
        $kaar->fourWitnessDocument = $request->fourWitnessDocument;

        $kaar->fiveWitnessName = $request->fiveWitnessName;
        $kaar->fiveWitnessPhone = $request->fiveWitnessPhone;
        $kaar->fiveWitnessAddress = $request->fiveWitnessAddress;
        $kaar->fiveWitnessDocument= $request->fiveWitnessDocument;


        $kaar->QiimahaNootaayada = $request->QiimahaNootaayada;
        $kaar->DateNotaayokaar = $request->DateNotaayokaar;

        if ($request->hasFile('ImageBuyer')) {
            $kaar->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $kaar->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $kaar->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $kaar->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $kaar->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $kaar->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }


        if ($request->hasFile('fiveWitnessImage')) {
            $kaar->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }

        //dd($request->all()); // Hubi xogta la helayo

        $kaar->save();

        return redirect()->route("admin.kaar.index")->with('success', 'Kaar saved successfully');

        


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

        $kaar = Kaar::find($id);
        return view("admin.kaar.edit", compact("kaar"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        
        $request->validate([
            "Tix"=>'required|numeric|min:0',
            'BuyerName' => 'required|string|max:255',
         
            'ImageBuyer' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneBuyer' => 'required|string',

            'SellerName' => 'required|string|max:255',
        
            'ImageSeller' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
           
            "shirkaddaKaarka"=>"required",
            "NoocaKeydka"=>"required",
           
            "shirkaddaKaarNumber"=>"required",
            "shirkaddaKaarAddress"=>"required",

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



            'QiimahaNootaayada' => 'required|min:0',
            'DateNotaayokaar' => 'required|date',
        ]);

        $kaar = Kaar::find($id);
        $kaar->Tix = $request->Tix;



        $kaar->BuyerName = $request->BuyerName;
        $kaar->PhoneBuyer = $request->PhoneBuyer;
        $kaar->SellerName = $request->SellerName;
     
     
        $kaar->shirkaddaKaarka = $request->shirkaddaKaarka;
        $kaar->shirkaddaKaarNumber = $request->shirkaddaKaarNumber;
        $kaar->shirkaddaKaarAddress = $request->shirkaddaKaarAddress;
        $kaar->NoocaKeydka = $request->NoocaKeydka;


      
        $kaar->oneWitnessName = $request->oneWitnessName;
        $kaar->oneWitnessPhone = $request->oneWitnessPhone;
        $kaar->oneWitnessAddress = $request->oneWitnessAddress;
        $kaar->oneWitnessDocument = $request->oneWitnessDocument;


        $kaar->twoWitnessName = $request->twoWitnessName;
        $kaar->twoWitnessPhone = $request->twoWitnessPhone;
        $kaar->twoWitnessAddress = $request->twoWitnessAddress;
        $kaar->twoWitnessDocument = $request->twoWitnessDocument;


        $kaar->threeWitnessName = $request->threeWitnessName;
        $kaar->threeWitnessPhone = $request->threeWitnessPhone;
        $kaar->threeWitnessAddress = $request->threeWitnessAddress;
        $kaar->threeWitnessDocument = $request->threeWitnessDocument;

        $kaar->fourWitnessName = $request->fourWitnessName;
        $kaar->fourWitnessPhone = $request->fourWitnessPhone;
        $kaar->fourWitnessAddress = $request->fourWitnessAddress;
        $kaar->fourWitnessDocument = $request->fourWitnessDocument;

        $kaar->fiveWitnessName = $request->fiveWitnessName;
        $kaar->fiveWitnessPhone = $request->fiveWitnessPhone;
        $kaar->fiveWitnessAddress = $request->fiveWitnessAddress;
        $kaar->fiveWitnessDocument= $request->fiveWitnessDocument;


        $kaar->QiimahaNootaayada = $request->QiimahaNootaayada;
        $kaar->DateNotaayokaar = $request->DateNotaayokaar;

        if ($request->hasFile('ImageBuyer')) {
            $this->deleteImage($kaar->ImageBuyer);
            $kaar->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $this->deleteImage($kaar->ImageSeller);
            $kaar->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($kaar->oneWitnessImage);
            $kaar->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($kaar->twoWitnessImage);
            $kaar->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($kaar->threeWitnessImage);
            $kaar->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($kaar->fourWitnessImage);
            $kaar->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($kaar->fiveWitnessImage);
            $kaar->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }


       

        //dd($request->all()); // Hubi xogta la helayo

        $kaar->save();
        return redirect()->route("admin.kaar.index")->with('success', 'Kaar updated successfully');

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

        $kaar = Kaar::find($id);

    
        if ($kaar->ImageBuyer && file_exists(public_path($kaar->ImageBuyer))) {
            unlink(public_path($kaar->ImageBuyer));
        }
    
        if ($kaar->ImageSeller && file_exists(public_path($kaar->ImageSeller))) {
            unlink(public_path($kaar->ImageSeller));
        }
    
        if ($kaar->oneWitnessImage && file_exists(public_path($kaar->oneWitnessImage))) {
            unlink(public_path($kaar->oneWitnessImage));
        }
    
        if ($kaar->twoWitnessImage && file_exists(public_path($kaar->twoWitnessImage))) {
            unlink(public_path($kaar->twoWitnessImage));
        }
    
        if ($kaar->threeWitnessImage && file_exists(public_path($kaar->threeWitnessImage))) {
            unlink(public_path($kaar->threeWitnessImage));
        }

        if ($kaar->fourWitnessImage && file_exists(public_path($kaar->fourWitnessImage))) {
            unlink(public_path($kaar->fourWitnessImage));
        }

        if ($kaar->fiveWitnessImage && file_exists(public_path($kaar->fiveWitnessImage))) {
            unlink(public_path($kaar->fiveWitnessImage));
        }
        // Tirtir xogta record-ka database-ka
        $kaar->delete();
    
        // Ku celin fariinta guusha
        return redirect()->route("admin.kaar.index")->with('success', 'kaar deleted successfully!');
    }


    public function Document(Request $request, $id){
        $kaar = kaar::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.kaar', compact('kaar'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaKaarka' .'  '. $kaar->BuyerName . '.pdf');

    }
}
