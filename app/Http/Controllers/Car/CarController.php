<?php

namespace App\Http\Controllers\Car;

use App\Models\Car;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
// use Image;
// use Intervention\Image\ImageManager;
// use Intervention\Image\Drivers\Imagick\Driver;
// use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cars = Car::orderBy("id","desc")->paginate(5);

        return view("admin.car.index", compact("cars"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.car.create");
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
            'BuyerName.required'=>"magaca waa khasab inaa qorto",
            'AddressBuyer' => 'required|string|max:255',
            'DocumentBuyer' => 'required|string|max:255',
            'ImageBuyer' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneBuyer' => 'required|string',

            'SellerName' => 'required|string|max:255',
            'AddressSeller' => 'required|string|max:255',
            'DocumentSeller' => 'required|string|max:255',
            'ImageSeller' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'PhoneSeller' => 'required|string',

            "Sanadka" => 'nullable|string|max:255',
            'NoocaGaariga' => 'required|string|max:255',
            "color" => 'required|string|max:255',
            'Midabkiisa' => 'required|string|max:255',
            'SerialNo' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            "LacagtiiAfsomali"=>"required",
            


          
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
            'DateNotaayoCar' => 'required|date',
        ]);

        // Abuurista Record cusub
        $car = new Car();
        $car->Tix = $request->Tix;
        $car->BuyerName = $request->BuyerName;
        $car->AddressBuyer = $request->AddressBuyer;
        $car->DocumentBuyer = $request->DocumentBuyer;
        $car->PhoneBuyer = $request->PhoneBuyer;

        $car->SellerName = $request->SellerName;
        $car->AddressSeller = $request->AddressSeller;
        $car->DocumentSeller = $request->DocumentSeller;
        $car->PhoneSeller = $request->PhoneSeller;

        $car->Sanadka = $request->Sanadka;
        $car->NoocaGaariga = $request->NoocaGaariga;
        $car->color = $request->color;
        $car->Midabkiisa = $request->Midabkiisa;
        $car->SerialNo = $request->SerialNo;
        $car->price = $request->price;
        $car->LacagtiiAfsomali= $request->LacagtiiAfsomali;


       

        $car->oneWitnessName = $request->oneWitnessName;
        $car->oneWitnessPhone = $request->oneWitnessPhone;
        $car->oneWitnessAddress = $request->oneWitnessAddress;
        $car->oneWitnessDocument = $request->oneWitnessDocument;


        $car->twoWitnessName = $request->twoWitnessName;
        $car->twoWitnessPhone = $request->twoWitnessPhone;
        $car->twoWitnessAddress = $request->twoWitnessAddress;
        $car->twoWitnessDocument = $request->twoWitnessDocument;


        $car->threeWitnessName = $request->threeWitnessName;
        $car->threeWitnessPhone = $request->threeWitnessPhone;
        $car->threeWitnessAddress = $request->threeWitnessAddress;
        $car->threeWitnessDocument = $request->threeWitnessDocument;

        $car->fourWitnessName = $request->fourWitnessName;
        $car->fourWitnessPhone = $request->fourWitnessPhone;
        $car->fourWitnessAddress = $request->fourWitnessAddress;
        $car->fourWitnessDocument = $request->fourWitnessDocument;

        $car->fiveWitnessName = $request->fiveWitnessName;
        $car->fiveWitnessPhone = $request->fiveWitnessPhone;
        $car->fiveWitnessAddress = $request->fiveWitnessAddress;
        $car->fiveWitnessDocument= $request->fiveWitnessDocument;
        





        $car->QiimahaNootaayada = $request->QiimahaNootaayada;
        $car->DateNotaayoCar = $request->DateNotaayoCar;



        // Maareynta Sawirrada
        if ($request->hasFile('ImageBuyer')) {
            $car->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $car->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $car->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $car->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $car->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $car->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }


        if ($request->hasFile('fiveWitnessImage')) {
            $car->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }

       // dd($request->all());



        // Save record-ka
        $car->save();

        return redirect()->route('admin.cars.index')->with('success', 'Car added successfully!');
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

        $car = Car::find($id);
        return view("admin.car.edit", compact("car"));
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
            "Sanadka" => 'nullable|string|max:255',
    
            'NoocaGaariga' => 'required|string|max:255',
            "color" => 'required|string|max:255',
            'Midabkiisa' => 'required|string|max:255',
            'SerialNo' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            "LacagtiiAfsomali"=>"required",

         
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
            'DateNotaayoCar' => 'required|date',
        ]);
    
        // Hel Record-ka hore
        $car = Car::findOrFail($id);
    
        // Update Xogta Text-ka
        $car->Tix = $request->Tix;
        $car->BuyerName = $request->BuyerName;
        $car->AddressBuyer = $request->AddressBuyer;
        $car->DocumentBuyer = $request->DocumentBuyer;
        $car->PhoneBuyer = $request->PhoneBuyer;
    
        $car->SellerName = $request->SellerName;
        $car->AddressSeller = $request->AddressSeller;
        $car->DocumentSeller = $request->DocumentSeller;
        $car->PhoneSeller = $request->PhoneSeller;

        $car->Sanadka = $request->Sanadka;
    
        $car->NoocaGaariga = $request->NoocaGaariga;
        $car->color = $request->color;
        $car->Midabkiisa = $request->Midabkiisa;
        $car->SerialNo = $request->SerialNo;
        $car->LacagtiiAfsomali= $request->LacagtiiAfsomali;

       
        
    
      
        $car->oneWitnessName = $request->oneWitnessName;
        $car->oneWitnessPhone = $request->oneWitnessPhone;
        $car->oneWitnessAddress = $request->oneWitnessAddress;
        $car->oneWitnessDocument = $request->oneWitnessDocument;


        $car->twoWitnessName = $request->twoWitnessName;
        $car->twoWitnessPhone = $request->twoWitnessPhone;
        $car->twoWitnessAddress = $request->twoWitnessAddress;
        $car->twoWitnessDocument = $request->twoWitnessDocument;


        $car->threeWitnessName = $request->threeWitnessName;
        $car->threeWitnessPhone = $request->threeWitnessPhone;
        $car->threeWitnessAddress = $request->threeWitnessAddress;
        $car->threeWitnessDocument = $request->threeWitnessDocument;

        $car->fourWitnessName = $request->fourWitnessName;
        $car->fourWitnessPhone = $request->fourWitnessPhone;
        $car->fourWitnessAddress = $request->fourWitnessAddress;
        $car->fourWitnessDocument = $request->fourWitnessDocument;

        $car->fiveWitnessName = $request->fiveWitnessName;
        $car->fiveWitnessPhone = $request->fiveWitnessPhone;
        $car->fiveWitnessAddress = $request->fiveWitnessAddress;
        $car->fiveWitnessDocument= $request->fiveWitnessDocument;

        $car->QiimahaNootaayada = $request->QiimahaNootaayada;
        $car->DateNotaayoCar = $request->DateNotaayoCar;
    
        // Maareynta Sawirrada (Haddii cusub la soo geliyo, kii hore waa la tirayaa)
      


        if ($request->hasFile('ImageBuyer')) {
            $this->deleteImage($car->ImageBuyer);
            $car->ImageBuyer = $this->saveImage($request->file('ImageBuyer'), 'buyers');
        }

        if ($request->hasFile('ImageSeller')) {
            $this->deleteImage($car->ImageSeller);
            $car->ImageSeller = $this->saveImage($request->file('ImageSeller'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($car->oneWitnessImage);
            $car->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($car->twoWitnessImage);
            $car->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($car->threeWitnessImage);
            $car->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($car->fourWitnessImage);
            $car->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }


        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($car->fiveWitnessImage);
            $car->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }
    
        // Save record-ka
        $car->save();
    
        return redirect()->route('admin.cars.index')->with('success', 'Car updated successfully!');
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

        $car = Car::findOrFail($id);
    
        // Tirtir Sawirrada haddii ay jiraan
        if ($car->ImageBuyer && file_exists(public_path($car->ImageBuyer))) {
            unlink(public_path($car->ImageBuyer));
        }
    
        if ($car->ImageSeller && file_exists(public_path($car->ImageSeller))) {
            unlink(public_path($car->ImageSeller));
        }
    
        if ($car->oneWitnessImage && file_exists(public_path($car->oneWitnessImage))) {
            unlink(public_path($car->oneWitnessImage));
        }
    
        if ($car->twoWitnessImage && file_exists(public_path($car->twoWitnessImage))) {
            unlink(public_path($car->twoWitnessImage));
        }
    
        if ($car->threeWitnessImage && file_exists(public_path($car->threeWitnessImage))) {
            unlink(public_path($car->threeWitnessImage));
        }

        if ($car->fourWitnessImage && file_exists(public_path($car->fourWitnessImage))) {
            unlink(public_path($car->fourWitnessImage));
        }

        if ($car->fiveWitnessImage && file_exists(public_path($car->fiveWitnessImage))) {
            unlink(public_path($car->fiveWitnessImage));
        }
    
        // Tirtir xogta record-ka database-ka
        $car->delete();
    
        // Ku celin fariinta guusha
        return redirect()->route('admin.cars.index')->with('success', 'Car deleted successfully!');
    }


    public function Document(Request $request, $id){

        $car = car::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Gaari', compact('car'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaGaariga' .'  '. $car->BuyerName . '.pdf');





    }

   

 

    // public function Document(Request $request, $id)
    // {
    //     $cacheKey = 'car_document_' . $id;
    
    //     // Cache PDF content to improve performance
    //     $pdfContent = Cache::remember($cacheKey, 3600, function () use ($id) {
    //         // Fetch the entire car record
    //         $car = Car::findOrFail($id);
    
    //         // Generate PDF with the fetched data
    //         $pdf = PDF::loadView('pdf.Gaari', compact('car'))->setPaper('A4', 'portrait');
    //         return $pdf->output();
    //     });
    
    //     // Return the PDF as a response
    //     return response($pdfContent)
    //                ->header('Content-Type', 'application/pdf');
    // }
    

}
