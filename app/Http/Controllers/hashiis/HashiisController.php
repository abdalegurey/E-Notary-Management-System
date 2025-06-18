<?php

namespace App\Http\Controllers\hashiis;

use App\Models\Hashiis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;



class HashiisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $Hashiisesh = Hashiis::orderBy("id","desc")->paginate(5);

      

        return view("admin.Hashiis.index", compact("Hashiisesh"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view("admin.Hashiis.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validate request
    $validatedData = $request->validate([
        "Tix"=>'required|numeric|min:0',
        "darafkaKoowaad" => "required|string",
        "Tix"=>'required|numeric|min:0',
        "MatalahaDarafkaKowaad" => "required|string",
        "TitlekaMatalahaDarafkaKowaad" => "nullable|string",
        "sawirkaTitlekaMatalahaDarafkoowaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
        
        "darafkalabaad" => "required|string",
        "MatalahaDarafkalabaad" => "required|string",
        "TitlekaMatalahaDarafkalabaad" => "nullable|string",
        "sawirkaTitlekaMatalahaDarafkalabaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
        
        "NoocaHashiiska" => "required|string",
        "numberkaQodobadaHashiiska" => "required|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20",
        
        "QodobkaKowaad" => "required|string",
        "QodobkaLabaad" => "nullable|string",
        "QodobkaSaddexaad" => "nullable|string",
        "QodobkaAfaraad" => "nullable|string",
        "QodobkaShanaad" => "nullable|string",
        "QodobkaLixaad" => "nullable|string",
        "QodobkaTodobaad" => "nullable|string",
        "QodobkaSiddeedaad" => "nullable|string",
        "QodobkaSagaalaad" => "nullable|string",
        "QodobkaTobnaad" => "nullable|string",
        "QodobkaKowIyoTobnaad" => "nullable|string",
        "QodobkaLaboIyoTobnaad" => "nullable|string",
        "QodobkaSaddexIyoTobnaad" => "nullable|string",
        "QodobkaAfarIyoTobnaad" => "nullable|string",
        "QodobkaShanIyoTobnaad" => "nullable|string",
        "QodobkaLixIyoTobnaad" => "nullable|string",
        "QodobkaTodobIyoTobnaad" => "nullable|string",
        "QodobkaSiddeedIyoTobnaad" => "nullable|string",
        "QodobkaSagaaliyoTobnaad" => "nullable|string",
        "QodobkaLabaatanaad" => "nullable|string",
        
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

        "QiimahaNootaayada" => "required|numeric",
        "DateNotaayoHashiis" => "required|date",
    ]);

    $hashiis= new Hashiis();
    $hashiis->Tix = $request->Tix;
    $hashiis->darafkaKoowaad = $request->darafkaKoowaad;
    $hashiis->MatalahaDarafkaKowaad = $request->MatalahaDarafkaKowaad;
    $hashiis->TitlekaMatalahaDarafkaKowaad= $request->TitlekaMatalahaDarafkaKowaad;

    $hashiis->darafkalabaad = $request->darafkalabaad;
    $hashiis->MatalahaDarafkalabaad = $request->MatalahaDarafkalabaad;
    $hashiis->TitlekaMatalahaDarafkalabaad = $request->TitlekaMatalahaDarafkalabaad;

    $hashiis->NoocaHashiiska = $request->NoocaHashiiska;
    $hashiis->numberkaQodobadaHashiiska = $request->numberkaQodobadaHashiiska;

    $hashiis->QodobkaKowaad = $request->QodobkaKowaad;
    $hashiis->QodobkaLabaad = $request->QodobkaLabaad;
    $hashiis->QodobkaSaddexaad = $request->QodobkaSaddexaad;
    $hashiis->QodobkaAfaraad = $request->QodobkaAfaraad;
    $hashiis->QodobkaShanaad = $request->QodobkaShanaad;
    $hashiis->QodobkaLixaad = $request->QodobkaLixaad;
    $hashiis->QodobkaTodobaad = $request->QodobkaTodobaad;
    $hashiis->QodobkaSiddeedaad = $request->QodobkaSiddeedaad;
    $hashiis->QodobkaSagaalaad = $request->QodobkaSagaalaad;
    $hashiis->QodobkaTobnaad = $request->QodobkaTobnaad;
    $hashiis->QodobkaKowIyoTobnaad = $request->QodobkaKowIyoTobnaad;
    $hashiis->QodobkaLaboIyoTobnaad = $request->QodobkaLaboIyoTobnaad;
    $hashiis->QodobkaSaddexIyoTobnaad = $request->QodobkaSaddexIyoTobnaad;
    $hashiis->QodobkaAfarIyoTobnaad = $request->QodobkaAfarIyoTobnaad;
    $hashiis->QodobkaShanIyoTobnaad = $request->QodobkaShanIyoTobnaad;
    $hashiis->QodobkaLixIyoTobnaad = $request->QodobkaLixIyoTobnaad;
    $hashiis->QodobkaTodobIyoTobnaad = $request->QodobkaTodobIyoTobnaad;
    $hashiis->QodobkaSiddeedIyoTobnaad = $request->QodobkaSiddeedIyoTobnaad;
    $hashiis->QodobkaSagaaliyoTobnaad = $request->QodobkaSagaaliyoTobnaad;
    $hashiis->QodobkaLabaatanaad = $request->QodobkaLabaatanaad;

   
    $hashiis->oneWitnessName = $request->oneWitnessName;
    $hashiis->oneWitnessPhone = $request->oneWitnessPhone;
    $hashiis->oneWitnessAddress = $request->oneWitnessAddress;
    $hashiis->oneWitnessDocument = $request->oneWitnessDocument;


    $hashiis->twoWitnessName = $request->twoWitnessName;
    $hashiis->twoWitnessPhone = $request->twoWitnessPhone;
    $hashiis->twoWitnessAddress = $request->twoWitnessAddress;
    $hashiis->twoWitnessDocument = $request->twoWitnessDocument;


    $hashiis->threeWitnessName = $request->threeWitnessName;
    $hashiis->threeWitnessPhone = $request->threeWitnessPhone;
    $hashiis->threeWitnessAddress = $request->threeWitnessAddress;
    $hashiis->threeWitnessDocument = $request->threeWitnessDocument;

    $hashiis->fourWitnessName = $request->fourWitnessName;
    $hashiis->fourWitnessPhone = $request->fourWitnessPhone;
    $hashiis->fourWitnessAddress = $request->fourWitnessAddress;
    $hashiis->fourWitnessDocument = $request->fourWitnessDocument;

    $hashiis->fiveWitnessName = $request->fiveWitnessName;
    $hashiis->fiveWitnessPhone = $request->fiveWitnessPhone;
    $hashiis->fiveWitnessAddress = $request->fiveWitnessAddress;
    $hashiis->fiveWitnessDocument= $request->fiveWitnessDocument;

    $hashiis->QiimahaNootaayada = $request->QiimahaNootaayada;
    $hashiis->DateNotaayoHashiis = $request->DateNotaayoHashiis;







    // Upload witness images if they exist
    if ($request->hasFile('sawirkaTitlekaMatalahaDarafkoowaad')) {
        $hashiis->sawirkaTitlekaMatalahaDarafkoowaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkoowaad'), 'buyers');
    }

    if ($request->hasFile('sawirkaTitlekaMatalahaDarafkalabaad')) {
        $hashiis->sawirkaTitlekaMatalahaDarafkalabaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkalabaad'), 'sellers');
    }

    if ($request->hasFile('oneWitnessImage')) {
        $hashiis->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
    }

    if ($request->hasFile('twoWitnessImage')) {
        $hashiis->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
    }

    
    if ($request->hasFile('threeWitnessImage')) {
        $hashiis->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
    }

    if ($request->hasFile('fourWitnessImage')) {
        $hashiis->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
    }


    if ($request->hasFile('fiveWitnessImage')) {
        $hashiis->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
    }

    //dd($request->all());
   // $hashiis->save();
   // return redirect()->route("admin.Hashiis.index")->with('success', 'Hashiis saved successfully');
   $hashiis->save();
return redirect()->route("admin.Hashiis.index")->with('success', 'Hashiis saved successfully');




  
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

        $hashiis = Hashiis::find($id);
        return view('admin.hashiis.edit', compact('hashiis'));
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
            "sawirkaTitlekaMatalahaDarafkaKowaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            
            "darafkalabaad" => "required|string",
            "MatalahaDarafkalabaad" => "required|string",
            "TitlekaMatalahaDarafkalabaad" => "nullable|string",
            "sawirkaTitlekaMatalahaDarafkalabaad"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            
            "NoocaHashiiska" => "required|string",
            "numberkaQodobadaHashiiska" => "required|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20",
            
            "QodobkaKowaad" => "required|string",
            "QodobkaLabaad" => "nullable|string",
            "QodobkaSaddexaad" => "nullable|string",
            "QodobkaAfaraad" => "nullable|string",
            "QodobkaShanaad" => "nullable|string",
            "QodobkaLixaad" => "nullable|string",
            "QodobkaTodobaad" => "nullable|string",
            "QodobkaSiddeedaad" => "nullable|string",
            "QodobkaSagaalaad" => "nullable|string",
            "QodobkaTobnaad" => "nullable|string",
            "QodobkaKowIyoTobnaad" => "nullable|string",
            "QodobkaLaboIyoTobnaad" => "nullable|string",
            "QodobkaSaddexIyoTobnaad" => "nullable|string",
            "QodobkaAfarIyoTobnaad" => "nullable|string",
            "QodobkaShanIyoTobnaad" => "nullable|string",
            "QodobkaLixIyoTobnaad" => "nullable|string",
            "QodobkaTodobIyoTobnaad" => "nullable|string",
            "QodobkaSiddeedIyoTobnaad" => "nullable|string",
            "QodobkaSagaaliyoTobnaad" => "nullable|string",
            "QodobkaLabaatanaad" => "nullable|string",
            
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
    
            "QiimahaNootaayada" => "required|numeric",
            "DateNotaayoHashiis" => "required|date",
        ]);

        $hashiis = Hashiis::findOrFail($id);
        $hashiis->Tix = $request->Tix;


        $hashiis->darafkaKoowaad = $request->darafkaKoowaad;
        $hashiis->MatalahaDarafkaKowaad = $request->MatalahaDarafkaKowaad;
        $hashiis->TitlekaMatalahaDarafkaKowaad= $request->TitlekaMatalahaDarafkaKowaad;
    
        $hashiis->darafkalabaad = $request->darafkalabaad;
        $hashiis->MatalahaDarafkalabaad = $request->MatalahaDarafkalabaad;
        $hashiis->TitlekaMatalahaDarafkalabaad = $request->TitlekaMatalahaDarafkalabaad;
    
        $hashiis->NoocaHashiiska = $request->NoocaHashiiska;
        $hashiis->numberkaQodobadaHashiiska = $request->numberkaQodobadaHashiiska;
    
        $hashiis->QodobkaKowaad = $request->QodobkaKowaad;
        $hashiis->QodobkaLabaad = $request->QodobkaLabaad;
        $hashiis->QodobkaSaddexaad = $request->QodobkaSaddexaad;
        $hashiis->QodobkaAfaraad = $request->QodobkaAfaraad;
        $hashiis->QodobkaShanaad = $request->QodobkaShanaad;
        $hashiis->QodobkaLixaad = $request->QodobkaLixaad;
        $hashiis->QodobkaTodobaad = $request->QodobkaTodobaad;
        $hashiis->QodobkaSiddeedaad = $request->QodobkaSiddeedaad;
        $hashiis->QodobkaSagaalaad = $request->QodobkaSagaalaad;
        $hashiis->QodobkaTobnaad = $request->QodobkaTobnaad;
        $hashiis->QodobkaKowIyoTobnaad = $request->QodobkaKowIyoTobnaad;
        $hashiis->QodobkaLaboIyoTobnaad = $request->QodobkaLaboIyoTobnaad;
        $hashiis->QodobkaSaddexIyoTobnaad = $request->QodobkaSaddexIyoTobnaad;
        $hashiis->QodobkaAfarIyoTobnaad = $request->QodobkaAfarIyoTobnaad;
        $hashiis->QodobkaShanIyoTobnaad = $request->QodobkaShanIyoTobnaad;
        $hashiis->QodobkaLixIyoTobnaad = $request->QodobkaLixIyoTobnaad;
        $hashiis->QodobkaTodobIyoTobnaad = $request->QodobkaTodobIyoTobnaad;
        $hashiis->QodobkaSiddeedIyoTobnaad = $request->QodobkaSiddeedIyoTobnaad;
        $hashiis->QodobkaSagaaliyoTobnaad = $request->QodobkaSagaaliyoTobnaad;
        $hashiis->QodobkaLabaatanaad = $request->QodobkaLabaatanaad;
    
        $hashiis->oneWitnessName = $request->oneWitnessName;
        $hashiis->oneWitnessPhone = $request->oneWitnessPhone;
        $hashiis->oneWitnessAddress = $request->oneWitnessAddress;
        $hashiis->oneWitnessDocument = $request->oneWitnessDocument;


        $hashiis->twoWitnessName = $request->twoWitnessName;
        $hashiis->twoWitnessPhone = $request->twoWitnessPhone;
        $hashiis->twoWitnessAddress = $request->twoWitnessAddress;
        $hashiis->twoWitnessDocument = $request->twoWitnessDocument;


        $hashiis->threeWitnessName = $request->threeWitnessName;
        $hashiis->threeWitnessPhone = $request->threeWitnessPhone;
        $hashiis->threeWitnessAddress = $request->threeWitnessAddress;
        $hashiis->threeWitnessDocument = $request->threeWitnessDocument;

        $hashiis->fourWitnessName = $request->fourWitnessName;
        $hashiis->fourWitnessPhone = $request->fourWitnessPhone;
        $hashiis->fourWitnessAddress = $request->fourWitnessAddress;
        $hashiis->fourWitnessDocument = $request->fourWitnessDocument;

        $hashiis->fiveWitnessName = $request->fiveWitnessName;
        $hashiis->fiveWitnessPhone = $request->fiveWitnessPhone;
        $hashiis->fiveWitnessAddress = $request->fiveWitnessAddress;
        $hashiis->fiveWitnessDocument= $request->fiveWitnessDocument;
    
        $hashiis->QiimahaNootaayada = $request->QiimahaNootaayada;
        $hashiis->DateNotaayoHashiis = $request->DateNotaayoHashiis;
    
    
    
    
    
    
        // Upload witness images if they exist
        if ($request->hasFile('sawirkaTitlekaMatalahaDarafkoowaad')) {
            $this->deleteImage($hashiis->sawirkaTitlekaMatalahaDarafkoowaad);
            $hashiis->sawirkaTitlekaMatalahaDarafkoowaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkoowaad'), 'buyers');
        }

        if ($request->hasFile('sawirkaTitlekaMatalahaDarafkalabaad')) {
            $this->deleteImage($hashiis->sawirkaTitlekaMatalahaDarafkalabaad);
            $hashiis->sawirkaTitlekaMatalahaDarafkalabaad = $this->saveImage($request->file('sawirkaTitlekaMatalahaDarafkalabaad'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($hashiis->oneWitnessImage);
            $hashiis->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($hashiis->twoWitnessImage);
            $hashiis->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($hashiis->threeWitnessImage);
            $hashiis->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($hashiis->fourWitnessImage);
            $hashiis->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($hashiis->fiveWitnessImage);
            $hashiis->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }

    

    //dd($request->all());
   // $hashiis->save();
   // return redirect()->route("admin.Hashiis.index")->with('success', 'Hashiis saved successfully');
    $hashiis->save();
 return redirect()->route("admin.Hashiis.index")->with('success', 'Hashiis Updated successfully');



    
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


 $hashiis = Hashiis::findOrFail($id);
       

    
        // Tirtir Sawirrada haddii ay jiraan
        if ($hashiis->sawirkaTitlekaMatalahaDarafkoowaad && file_exists(public_path($hashiis->sawirkaTitlekaMatalahaDarafkoowaad))) {
            unlink(public_path($hashiis->sawirkaTitlekaMatalahaDarafkoowaad));
        }
    
        if ($hashiis->sawirkaTitlekaMatalahaDarafkalabaad && file_exists(public_path($hashiis->sawirkaTitlekaMatalahaDarafkalabaad))) {
            unlink(public_path($hashiis->sawirkaTitlekaMatalahaDarafkalabaad));
        }
    
        if ($hashiis->oneWitnessImage && file_exists(public_path($hashiis->oneWitnessImage))) {
            unlink(public_path($hashiis->oneWitnessImage));
        }
    
        if ($hashiis->twoWitnessImage && file_exists(public_path($hashiis->twoWitnessImage))) {
            unlink(public_path($hashiis->twoWitnessImage));
        }
    
        if ($hashiis->threeWitnessImage && file_exists(public_path($hashiis->threeWitnessImage))) {
            unlink(public_path($hashiis->threeWitnessImage));
        }

        if ($hashiis->fourWitnessImage && file_exists(public_path($hashiis->fourWitnessImage))) {
            unlink(public_path($hashiis->fourWitnessImage));
        }

        if ($hashiis->fiveWitnessImage && file_exists(public_path($hashiis->fiveWitnessImage))) {
            unlink(public_path($hashiis->fiveWitnessImage));
        }
    
        // Tirtir xogta record-ka database-ka
        $hashiis->delete();
        return redirect()->route("admin.Hashiis.index")->with('success', 'Hashiis deleted successfully');
    }


    public function Document(Request $request, $id){
        $hashiis = Hashiis::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.Hashiis', compact('hashiis'))->setPaper('A4', 'portrait');

        return $pdf->stream('Xogtahashiiska' .'  '. $hashiis->darafkaKoowaad. '.pdf');

    }
}
