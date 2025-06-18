<?php

namespace App\Http\Controllers\DamaanadShaqaale;

use Illuminate\Http\Request;
use App\Models\DamaanadShaqaale;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class DamaanadShaqaaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

          //
          $Damaanads = DamaanadShaqaale::orderBy("id","desc")->paginate(5);

      

          return view("admin.DamaanadShaqaale.index", compact("Damaanads"));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //


        return view("admin.DamaanadShaqaale.create");


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "MagacaDamiinka"=>'required|string|max:245',
            "PhoneDaminka"=>"required",
          
            "sawirkaDamiin"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "MagacaShaqaalaha"=>"required",
            "SawirkaShaqaalaha"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "MagacaShaqaalahaHooyadiis"=>"required",
            "CompanyName"=>"required",
            "MagacaMatalahaShirkadda"=>"required",
            "sawirkaMatalahaShirkadda"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "TitlekaMatalahaShirkadda"=>"nullable",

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
        "DateNotaayoDamaanad" => "required|date",





        ]);

        $damaanad = new DamaanadShaqaale();
        $damaanad->Tix = $request->Tix;
        $damaanad->MagacaDamiinka = $request->MagacaDamiinka;
        $damaanad->PhoneDaminka = $request->PhoneDaminka;
       
        $damaanad->MagacaShaqaalaha = $request->MagacaShaqaalaha;
     
        $damaanad->MagacaShaqaalahaHooyadiis = $request->MagacaShaqaalahaHooyadiis;
        $damaanad->CompanyName = $request->CompanyName;
        $damaanad->MagacaMatalahaShirkadda = $request->MagacaMatalahaShirkadda;

        $damaanad->TitlekaMatalahaShirkadda = $request->TitlekaMatalahaShirkadda;

        $damaanad->oneWitnessName = $request->oneWitnessName;


        $damaanad->oneWitnessPhone = $request->oneWitnessPhone;
        $damaanad->oneWitnessAddress = $request->oneWitnessAddress;
        $damaanad->oneWitnessDocument = $request->oneWitnessDocument;
    
    
        $damaanad->twoWitnessName = $request->twoWitnessName;
        $damaanad->twoWitnessPhone = $request->twoWitnessPhone;
        $damaanad->twoWitnessAddress = $request->twoWitnessAddress;
        $damaanad->twoWitnessDocument = $request->twoWitnessDocument;
    
    
        $damaanad->threeWitnessName = $request->threeWitnessName;
        $damaanad->threeWitnessPhone = $request->threeWitnessPhone;
        $damaanad->threeWitnessAddress = $request->threeWitnessAddress;
        $damaanad->threeWitnessDocument = $request->threeWitnessDocument;
    
        $damaanad->fourWitnessName = $request->fourWitnessName;
        $damaanad->fourWitnessPhone = $request->fourWitnessPhone;
        $damaanad->fourWitnessAddress = $request->fourWitnessAddress;
        $damaanad->fourWitnessDocument = $request->fourWitnessDocument;
    
        $damaanad->fiveWitnessName = $request->fiveWitnessName;
        $damaanad->fiveWitnessPhone = $request->fiveWitnessPhone;
        $damaanad->fiveWitnessAddress = $request->fiveWitnessAddress;
        $damaanad->fiveWitnessDocument= $request->fiveWitnessDocument;





        $damaanad->QiimahaNootaayada = $request->QiimahaNootaayada;
        $damaanad->DateNotaayoDamaanad = $request->DateNotaayoDamaanad;





        if ($request->hasFile('sawirkaDamiin')) {
            $damaanad->sawirkaDamiin = $this->saveImage($request->file('sawirkaDamiin'), 'buyers');
        }
    
        if ($request->hasFile('SawirkaShaqaalaha')) {
            $damaanad->SawirkaShaqaalaha = $this->saveImage($request->file('SawirkaShaqaalaha'), 'sellers');
        }

        if ($request->hasFile('sawirkaMatalahaShirkadda')) {
            $damaanad->sawirkaMatalahaShirkadda = $this->saveImage($request->file('sawirkaMatalahaShirkadda'), 'sellers');
        }
    
        if ($request->hasFile('oneWitnessImage')) {
            $damaanad->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }
    
        if ($request->hasFile('twoWitnessImage')) {
            $damaanad->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }
    
        
        if ($request->hasFile('threeWitnessImage')) {
            $damaanad->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }
    
        if ($request->hasFile('fourWitnessImage')) {
            $damaanad->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }
    
    
        if ($request->hasFile('fiveWitnessImage')) {
            $damaanad->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }
        $damaanad->save();

        return redirect()->route("admin.DamaanadShaqaale.index")->with("success", "Damaanad Shaqaaleo kaydi baasho");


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


        $damaanad = DamaanadShaqaale::findOrFail($id);
        return view('admin.DamaanadShaqaale.edit', compact('damaanad'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "MagacaDamiinka"=>'required|string|max:245',
            "PhoneDaminka"=>"required",
            
            "sawirkaDamiin"=>"nullable",
            "MagacaShaqaalaha"=>"required",
            "SawirkaShaqaalaha"=>"nullable",
            "MagacaShaqaalahaHooyadiis"=>"required",
            "CompanyName"=>"required",
            "MagacaMatalahaShirkadda"=>"required",
            "sawirkaMatalahaShirkadda"=>"nullable",
            "TitlekaMatalahaShirkadda"=>"nullable",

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
        "DateNotaayoDamaanad" => "required|date",





        ]);

        $damaanad = DamaanadShaqaale::findOrFail($id);
        $damaanad->Tix = $request->Tix;
        $damaanad->MagacaDamiinka = $request->MagacaDamiinka;
        $damaanad->PhoneDaminka = $request->PhoneDaminka;
       
       
        $damaanad->MagacaShaqaalaha = $request->MagacaShaqaalaha;
        
        $damaanad->MagacaShaqaalahaHooyadiis = $request->MagacaShaqaalahaHooyadiis;
        $damaanad->CompanyName = $request->CompanyName;
        $damaanad->MagacaMatalahaShirkadda = $request->MagacaMatalahaShirkadda;
       
        $damaanad->TitlekaMatalahaShirkadda = $request->TitlekaMatalahaShirkadda;
        $damaanad->oneWitnessName = $request->oneWitnessName;

        $damaanad->oneWitnessPhone = $request->oneWitnessPhone;
        $damaanad->oneWitnessAddress = $request->oneWitnessAddress;
        $damaanad->oneWitnessDocument = $request->oneWitnessDocument;
    
    
        $damaanad->twoWitnessName = $request->twoWitnessName;
        $damaanad->twoWitnessPhone = $request->twoWitnessPhone;
        $damaanad->twoWitnessAddress = $request->twoWitnessAddress;
        $damaanad->twoWitnessDocument = $request->twoWitnessDocument;
    
    
        $damaanad->threeWitnessName = $request->threeWitnessName;
        $damaanad->threeWitnessPhone = $request->threeWitnessPhone;
        $damaanad->threeWitnessAddress = $request->threeWitnessAddress;
        $damaanad->threeWitnessDocument = $request->threeWitnessDocument;
    
        $damaanad->fourWitnessName = $request->fourWitnessName;
        $damaanad->fourWitnessPhone = $request->fourWitnessPhone;
        $damaanad->fourWitnessAddress = $request->fourWitnessAddress;
        $damaanad->fourWitnessDocument = $request->fourWitnessDocument;
    
        $damaanad->fiveWitnessName = $request->fiveWitnessName;
        $damaanad->fiveWitnessPhone = $request->fiveWitnessPhone;
        $damaanad->fiveWitnessAddress = $request->fiveWitnessAddress;
        $damaanad->fiveWitnessDocument= $request->fiveWitnessDocument;


        if ($request->hasFile('sawirkaDamiin')) {
            $this->deleteImage($damaanad->sawirkaDamiin);
            $damaanad->sawirkaDamiin = $this->saveImage($request->file('sawirkaDamiin'), 'buyers');
        }

        if ($request->hasFile('SawirkaShaqaalaha')) {
            $this->deleteImage($damaanad->SawirkaShaqaalaha);
            $damaanad->SawirkaShaqaalaha = $this->saveImage($request->file('SawirkaShaqaalaha'), 'sellers');
        }

        if ($request->hasFile('sawirkaMatalahaShirkadda')) {
            $this->deleteImage($damaanad->sawirkaMatalahaShirkadda);
            $damaanad->sawirkaMatalahaShirkadda = $this->saveImage($request->file('sawirkaMatalahaShirkadda'), 'sellers');
        }

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($damaanad->oneWitnessImage);
            $damaanad->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($damaanad->twoWitnessImage);
            $damaanad->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($damaanad->threeWitnessImage);
            $damaanad->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($damaanad->fourWitnessImage);
            $damaanad->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($damaanad->fiveWitnessImage);
            $damaanad->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }


        $damaanad->QiimahaNootaayada = $request->QiimahaNootaayada;
        $damaanad->DateNotaayoDamaanad = $request->DateNotaayoDamaanad;

        $damaanad->save();
        return redirect()->route("admin.DamaanadShaqaale.index")->with('success', 'Damaanad Shaqaale Updated Successfully');

        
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

        $damaanad = DamaanadShaqaale::findOrFail($id);
       

    
        // Tirtir Sawirrada haddii ay jiraan
        if ($damaanad->sawirkaDamiin && file_exists(public_path($damaanad->sawirkaDamiin))) {
            unlink(public_path($damaanad->sawirkaDamiin));
        }
    
        if ($damaanad->SawirkaShaqaalaha && file_exists(public_path($damaanad->SawirkaShaqaalaha))) {
            unlink(public_path($damaanad->SawirkaShaqaalaha));
        }

        if ($damaanad->sawirkaMatalahaShirkadda && file_exists(public_path($damaanad->sawirkaMatalahaShirkadda))) {
            unlink(public_path($damaanad->sawirkaMatalahaShirkadda));
        }
    
        if ($damaanad->oneWitnessImage && file_exists(public_path($damaanad->oneWitnessImage))) {
            unlink(public_path($damaanad->oneWitnessImage));
        }
    
        if ($damaanad->twoWitnessImage && file_exists(public_path($damaanad->twoWitnessImage))) {
            unlink(public_path($damaanad->twoWitnessImage));
        }
    
        if ($damaanad->threeWitnessImage && file_exists(public_path($damaanad->threeWitnessImage))) {
            unlink(public_path($damaanad->threeWitnessImage));
        }

        if ($damaanad->fourWitnessImage && file_exists(public_path($damaanad->fourWitnessImage))) {
            unlink(public_path($damaanad->fourWitnessImage));
        }

        if ($damaanad->fiveWitnessImage && file_exists(public_path($damaanad->fiveWitnessImage))) {
            unlink(public_path($damaanad->fiveWitnessImage));
        }
    
        // Tirtir xogta record-ka database-ka
        $damaanad->delete();
        return redirect()->route("admin.DamaanadShaqaale.index")->with('success', 'Damaanad Shaqaale Deleted Successfully');
        


      

    }

    public function Document(Request $request, $id){
        $damaanad =DamaanadShaqaale::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.DamaanadShaqaale', compact('damaanad'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaDamaanadShaqaale' .'  '. $damaanad->MagacaDamiinka. '.pdf');

    }
}
