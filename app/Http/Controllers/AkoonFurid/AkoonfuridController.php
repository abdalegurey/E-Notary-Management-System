<?php

namespace App\Http\Controllers\AkoonFurid;

use App\Models\AkoonFurid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class AkoonfuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $akoons = AkoonFurid::orderBy("id","desc")->paginate(5);

        return view("admin.AkoonFurid.index", compact("akoons"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view("admin.AkoonFurid.create");

       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)  {
        //

        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "ShaqsigaLoofurayo"=>"required",
            "sawirkashaqsigaLoofurayo"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "BankName"=>"required",
            "Address"=>"required",

            "MagacaAkoonkaLaguqorayo"=>"required",
            "oneRemoveName"=>"required",
            "oneRemovePhone"=>"required",
            "oneRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "twoRemoveName"=>"required",
            "twoRemovePhone"=>"required",
            "twoRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "threeRemoveName"=>"nullable",
            "threeRemovePhone"=>"nullable",
            "threeRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "fourRemoveName"=>"nullable",
            "fourRemovePhone"=>"nullable",
            "fourRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',


            "fiveRemoveName"=>"nullable",
            "fiveRemovePhone"=>"nullable",
            "fiveRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',


            "QiimahaNootaayada" => "required|numeric",
            "DateNotaayoAkoonFurid" => "required|date",




        ]);


        $akoon= new AkoonFurid();

        $akoon->Tix= $request->Tix;
        $akoon->ShaqsigaLoofurayo= $request->ShaqsigaLoofurayo;
        //$akoon->sawirkashaqsigaLoofurayo= $request->sawirkashaqsigaLoofurayo;
        $akoon->BankName= $request->BankName;
        $akoon->Address= $request->Address;
        $akoon->MagacaAkoonkaLaguqorayo= $request->MagacaAkoonkaLaguqorayo;
        $akoon->oneRemoveName=$request->oneRemoveName;
        $akoon->oneRemovePhone= $request->oneRemovePhone;

        $akoon->twoRemoveName=$request->twoRemoveName;
        $akoon->twoRemovePhone= $request->twoRemovePhone;

        $akoon->threeRemoveName=$request->threeRemoveName;
        $akoon->threeRemovePhone= $request->threeRemovePhone;


        $akoon->fourRemoveName=$request->fourRemoveName;
        $akoon->fourRemovePhone= $request->fourRemovePhone;


        $akoon->fiveRemoveName=$request->fiveRemoveName;
        $akoon->fiveRemovePhone= $request->fiveRemovePhone;






        $akoon->QiimahaNootaayada=$request->QiimahaNootaayada;
        $akoon->DateNotaayoAkoonFurid= $request->DateNotaayoAkoonFurid;





         // Upload witness images if they exist
    if ($request->hasFile('sawirkashaqsigaLoofurayo')) {
        $akoon->sawirkashaqsigaLoofurayo = $this->saveImage($request->file('sawirkashaqsigaLoofurayo'), 'buyers');
    }



    if ($request->hasFile('oneRemoveImage')) {
        $akoon->oneRemoveImage = $this->saveImage($request->file('oneRemoveImage'), 'witnesses');
    }

    if ($request->hasFile('twoRemoveImage')) {
        $akoon->twoRemoveImage = $this->saveImage($request->file('twoRemoveImage'), 'witnesses');
    }

    
    if ($request->hasFile('threeRemoveImage')) {
        $akoon->threeRemoveImage = $this->saveImage($request->file('threeRemoveImage'), 'witnesses');
    }

    if ($request->hasFile('fourRemoveImage')) {
        $akoon->fourRemoveImage = $this->saveImage($request->file('fourRemoveImage'), 'witnesses');
    }


    if ($request->hasFile('fiveRemoveImage')) {
        $akoon->fiveRemoveImage = $this->saveImage($request->file('fiveRemoveImage'), 'witnesses');
    } 


   // dd($request->all());
   
    $akoon->save();

    return redirect()->route("admin.CodsiAkoonFurid.index")->with('success', 'Codsi Akoon furid  Updated Successfully');



    }

    private function saveImage($file, $folder){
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

        $akoon = AkoonFurid::find($id);
        return view("admin.AkoonFurid.edit", compact("akoon"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "ShaqsigaLoofurayo"=>"required",
            "sawirkashaqsigaLoofurayo"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "BankName"=>"required",
            "Address"=>"required",

            "MagacaAkoonkaLaguqorayo"=>"required",
            "oneRemoveName"=>"required",
            "oneRemovePhone"=>"required",
            "oneRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "twoRemoveName"=>"nullable",
            "twoRemovePhone"=>"nullable",
            "twoRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "threeRemoveName"=>"nullable",
            "threeRemovePhone"=>"nullable",
            "threeRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',

            "fourRemoveName"=>"nullable",
            "fourRemovePhone"=>"nullable",
            "fourRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',


            "fiveRemoveName"=>"nullable",
            "fiveRemovePhone"=>"nullable",
            "fiveRemoveImage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',


            "QiimahaNootaayada" => "required|numeric",
            "DateNotaayoAkoonFurid" => "required|date",




        ]);


        $akoon = AkoonFurid::findOrFail($id);

        $akoon->Tix= $request->Tix;
        $akoon->ShaqsigaLoofurayo= $request->ShaqsigaLoofurayo;
        //$akoon->sawirkashaqsigaLoofurayo= $request->sawirkashaqsigaLoofurayo;
        $akoon->BankName= $request->BankName;
        $akoon->Address= $request->Address;
        $akoon->MagacaAkoonkaLaguqorayo= $request->MagacaAkoonkaLaguqorayo;
        $akoon->oneRemoveName=$request->oneRemoveName;
        $akoon->oneRemovePhone= $request->oneRemovePhone;

        $akoon->twoRemoveName=$request->twoRemoveName;
        $akoon->twoRemovePhone= $request->twoRemovePhone;

        $akoon->threeRemoveName=$request->threeRemoveName;
        $akoon->threeRemovePhone= $request->threeRemovePhone;


        $akoon->fourRemoveName=$request->fourRemoveName;
        $akoon->fourRemovePhone= $request->fourRemovePhone;


        $akoon->fiveRemoveName=$request->fiveRemoveName;
        $akoon->fiveRemovePhone= $request->fiveRemovePhone;






        $akoon->QiimahaNootaayada=$request->QiimahaNootaayada;
        $akoon->DateNotaayoAkoonFurid= $request->DateNotaayoAkoonFurid;

        if ($request->hasFile('sawirkashaqsigaLoofurayo')) {
            $this->deleteImage($akoon->sawirkashaqsigaLoofurayo);
            $akoon->sawirkashaqsigaLoofurayo = $this->saveImage($request->file('sawirkashaqsigaLoofurayo'), 'buyers');
        }

       

        if ($request->hasFile('oneRemoveImage')) {
            $this->deleteImage($akoon->oneRemoveImage);
            $akoon->oneRemoveImage = $this->saveImage($request->file('oneRemoveImage'), 'witnesses');
        }

        if ($request->hasFile('twoRemoveImage')) {
            $this->deleteImage($akoon->twoRemoveImage);
            $akoon->twoRemoveImage = $this->saveImage($request->file('twoRemoveImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeRemoveImage')) {
            $this->deleteImage($akoon->threeRemoveImage);
            $akoon->threeRemoveImage = $this->saveImage($request->file('threeRemoveImage'), 'witnesses');
        }

        if ($request->hasFile('fourRemoveImage')) {
            $this->deleteImage($akoon->fourRemoveImage);
            $akoon->fourRemoveImage = $this->saveImage($request->file('fourRemoveImage'), 'witnesses');
        }

        if ($request->hasFile('fiveRemoveImage')) {
            $this->deleteImage($akoon->fiveRemoveImage);
            $akoon->fiveRemoveImage = $this->saveImage($request->file('fiveRemoveImage'), 'witnesses');
        }

        $akoon->save();
        return redirect()->route("admin.CodsiAkoonFurid.index")->with('success', 'Codsi Akoon furid Updated Successfully');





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
        $akoon = AkoonFurid::findOrFail($id);

        if ($akoon->sawirkashaqsigaLoofurayo && file_exists(public_path($akoon->sawirkashaqsigaLoofurayo))) {
            unlink(public_path($akoon->sawirkashaqsigaLoofurayo));
        }
    
       
    
        if ($akoon->oneRemoveImage && file_exists(public_path($akoon->oneRemoveImage))) {
            unlink(public_path($akoon->oneRemoveImage));
        }
    
        if ($akoon->twoRemoveImage && file_exists(public_path($akoon->twoRemoveImage))) {
            unlink(public_path($akoon->twoRemoveImage));
        }
    
        if ($akoon->threeRemoveImage && file_exists(public_path($akoon->threeRemoveImage))) {
            unlink(public_path($akoon->threeRemoveImage));
        }

        if ($akoon->fourRemoveImage && file_exists(public_path($akoon->fourRemoveImage))) {
            unlink(public_path($akoon->fourRemoveImage));
        }

        if ($akoon->fiveRemoveImage && file_exists(public_path($akoon->fiveRemoveImage))) {
            unlink(public_path($akoon->fiveRemoveImage));
        }

        $akoon->delete();
        return redirect()->route("admin.CodsiAkoonFurid.index")->with('success', 'Codsi Akoon Furid Deleted Successfully');







    }


    public function Document(Request $request, $id){
        $akoon = AkoonFurid::findOrFail($id);

        

        $pdf = PDF::loadView('pdf.akoon', compact('akoon'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaCodsiAkoonfurid' .'  '. $akoon->ShaqsigaLoofurayo. '.pdf');

    }
}
