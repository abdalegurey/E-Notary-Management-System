<?php

namespace App\Http\Controllers\Suberlogo;

use App\Models\Suberloogo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class SuberlogoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        
        $subers = Suberloogo::orderBy("id","desc")->paginate(5);

      

        return view("admin.Suberloogo.index", compact("subers"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.Suberloogo.create");


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        //
        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "ownerName"=>"required",
            "jinsiyad"=>"required",
            "magalaada"=>"required",
            "ownerMotherName"=>"required",
            "phone"=>"required",
            "ownerimage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "Bari"=>"required", 
            "Waqooyi"=>"required",
            "koonfur"=>"required",
            "Galbeed"=>"required",
            "xaafadda"=>"required",
            "Zone"=>"required",

            "Type"=>"required",
            "qolalka"=>"nullable",
            "suuliyaasha"=>"nullable",
            "jikooyinka"=>"nullable",
            "Deyr"=>"nullable",

            "east"=>"required",
            "west"=>"required",
            "north"=>"required",
            "south"=>"required",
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
            "DateNotaayoSuberloogo" => "required|date",


        ]);
        $suberlogo = new Suberloogo();
        $suberlogo->Tix = $request->Tix;
        $suberlogo->ownerName = $request->ownerName;
        $suberlogo->jinsiyad = $request->jinsiyad;
        $suberlogo->magalaada = $request->magalaada;
        $suberlogo->ownerMotherName = $request->ownerMotherName;
        $suberlogo->phone = $request->phone;
        
        $suberlogo->Bari = $request->Bari;
        $suberlogo->Waqooyi = $request->Waqooyi;
        $suberlogo->koonfur = $request->koonfur;
        $suberlogo->Galbeed = $request->Galbeed;
        $suberlogo->xaafadda = $request->xaafadda;
        $suberlogo->Zone = $request->Zone;
        $suberlogo->Type = $request->Type;
        $suberlogo->qolalka = $request->qolalka;
        $suberlogo->suuliyaasha = $request->suuliyaasha;
        $suberlogo->jikooyinka = $request->jikooyinka;
        $suberlogo->Deyr = $request->Deyr;
        $suberlogo->east = $request->east;
        $suberlogo->west = $request->west;
        $suberlogo->north = $request->north;
        $suberlogo->south = $request->south;


        $suberlogo->oneWitnessName = $request->oneWitnessName;
        $suberlogo->oneWitnessPhone = $request->oneWitnessPhone;
        $suberlogo->oneWitnessAddress = $request->oneWitnessAddress;
        $suberlogo->oneWitnessDocument = $request->oneWitnessDocument;


        $suberlogo->twoWitnessName = $request->twoWitnessName;
        $suberlogo->twoWitnessPhone = $request->twoWitnessPhone;
        $suberlogo->twoWitnessAddress = $request->twoWitnessAddress;
        $suberlogo->twoWitnessDocument = $request->twoWitnessDocument;


        $suberlogo->threeWitnessName = $request->threeWitnessName;
        $suberlogo->threeWitnessPhone = $request->threeWitnessPhone;
        $suberlogo->threeWitnessAddress = $request->threeWitnessAddress;
        $suberlogo->threeWitnessDocument = $request->threeWitnessDocument;

        $suberlogo->fourWitnessName = $request->fourWitnessName;
        $suberlogo->fourWitnessPhone = $request->fourWitnessPhone;
        $suberlogo->fourWitnessAddress = $request->fourWitnessAddress;
        $suberlogo->fourWitnessDocument = $request->fourWitnessDocument;

        $suberlogo->fiveWitnessName = $request->fiveWitnessName;
        $suberlogo->fiveWitnessPhone = $request->fiveWitnessPhone;
        $suberlogo->fiveWitnessAddress = $request->fiveWitnessAddress;
        $suberlogo->fiveWitnessDocument= $request->fiveWitnessDocument;





        $suberlogo->QiimahaNootaayada = $request->QiimahaNootaayada;
        $suberlogo->DateNotaayoSuberloogo = $request->DateNotaayoSuberloogo;

        if ($request->hasFile('ownerimage')) {
            $suberlogo->ownerimage = $this->saveImage($request->file('ownerimage'), 'buyers');
        }
    
        
    
        if ($request->hasFile('oneWitnessImage')) {
            $suberlogo->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }
    
        if ($request->hasFile('twoWitnessImage')) {
            $suberlogo->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }
    
        
        if ($request->hasFile('threeWitnessImage')) {
            $suberlogo->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }
    
        if ($request->hasFile('fourWitnessImage')) {
            $suberlogo->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }
    
    
        if ($request->hasFile('fiveWitnessImage')) {
            $suberlogo->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }

       // dd($request->all());

        $suberlogo->save();
        return redirect()->route("admin.Suberlogo.index")->with('success', 'Suberloogo saved successfully');


    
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

        $suberlogo = Suberloogo::find($id);
        return view("admin.Suberloogo.edit", compact('suberlogo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validatedData = $request->validate([
            "Tix"=>'required|numeric|min:0',
            "ownerName"=>"required",
            "jinsiyad"=>"required",
            "magalaada"=>"required",
            "ownerMotherName"=>"required",
            "phone"=>"required",
            "ownerimage"=>'nullable|file|mimes:jpeg,png,jpg|max:1024',
            "Bari"=>"required", 
            "Waqooyi"=>"required",
            "koonfur"=>"required",
            "Galbeed"=>"required",
            "xaafadda"=>"required",
            "Zone"=>"required",
            "Type"=>"required",
            "qolalka"=>"nullable",
            "suuliyaasha"=>"nullable",
            "jikooyinka"=>"nullable",
            "Deyr"=>"nullable",

            "east"=>"required",
            "west"=>"required",
            "north"=>"required",
            "south"=>"required",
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
            "DateNotaayoSuberloogo" => "required|date",


        ]);

        $suberlogo = Suberloogo::find($id);

        $suberlogo->Tix = $request->Tix;
        $suberlogo->ownerName = $request->ownerName;
        $suberlogo->jinsiyad = $request->jinsiyad;
        $suberlogo->magalaada = $request->magalaada;
        $suberlogo->ownerMotherName = $request->ownerMotherName;
        $suberlogo->phone = $request->phone;
        
        $suberlogo->Bari = $request->Bari;
        $suberlogo->Waqooyi = $request->Waqooyi;
        $suberlogo->koonfur = $request->koonfur;
        $suberlogo->Galbeed = $request->Galbeed;
        $suberlogo->xaafadda = $request->xaafadda;
        $suberlogo->Zone = $request->Zone;
        $suberlogo->Type = $request->Type;
        $suberlogo->qolalka = $request->qolalka;
        $suberlogo->suuliyaasha = $request->suuliyaasha;
        $suberlogo->jikooyinka = $request->jikooyinka;
        $suberlogo->Deyr = $request->Deyr;

        
        $suberlogo->east = $request->east;
        $suberlogo->west = $request->west;
        $suberlogo->north = $request->north;
        $suberlogo->south = $request->south;


        $suberlogo->oneWitnessName = $request->oneWitnessName;
        $suberlogo->oneWitnessPhone = $request->oneWitnessPhone;
        $suberlogo->oneWitnessAddress = $request->oneWitnessAddress;
        $suberlogo->oneWitnessDocument = $request->oneWitnessDocument;


        $suberlogo->twoWitnessName = $request->twoWitnessName;
        $suberlogo->twoWitnessPhone = $request->twoWitnessPhone;
        $suberlogo->twoWitnessAddress = $request->twoWitnessAddress;
        $suberlogo->twoWitnessDocument = $request->twoWitnessDocument;


        $suberlogo->threeWitnessName = $request->threeWitnessName;
        $suberlogo->threeWitnessPhone = $request->threeWitnessPhone;
        $suberlogo->threeWitnessAddress = $request->threeWitnessAddress;
        $suberlogo->threeWitnessDocument = $request->threeWitnessDocument;

        $suberlogo->fourWitnessName = $request->fourWitnessName;
        $suberlogo->fourWitnessPhone = $request->fourWitnessPhone;
        $suberlogo->fourWitnessAddress = $request->fourWitnessAddress;
        $suberlogo->fourWitnessDocument = $request->fourWitnessDocument;

        $suberlogo->fiveWitnessName = $request->fiveWitnessName;
        $suberlogo->fiveWitnessPhone = $request->fiveWitnessPhone;
        $suberlogo->fiveWitnessAddress = $request->fiveWitnessAddress;
        $suberlogo->fiveWitnessDocument= $request->fiveWitnessDocument;

        if ($request->hasFile('ownerimage')) {
            $this->deleteImage($suberlogo->ownerimage);
            $suberlogo->ownerimage = $this->saveImage($request->file('ownerimage'), 'buyers');
        }

       

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($suberlogo->oneWitnessImage);
            $suberlogo->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($suberlogo->twoWitnessImage);
            $suberlogo->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($suberlogo->threeWitnessImage);
            $suberlogo->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($suberlogo->fourWitnessImage);
            $suberlogo->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($suberlogo->fiveWitnessImage);
            $suberlogo->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }






        $suberlogo->QiimahaNootaayada = $request->QiimahaNootaayada;
        $suberlogo->DateNotaayoSuberloogo = $request->DateNotaayoSuberloogo;
        $suberlogo->save();
        return redirect()->route("admin.Suberlogo.index")->with('success', 'Suberlogo updated successfully');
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

        $suberlogo = Suberloogo::find($id);

        if ($suberlogo->ownerimage && file_exists(public_path($suberlogo->ownerimage))) {
            unlink(public_path($suberlogo->ownerimage));
        }
    
       
    
        if ($suberlogo->oneWitnessImage && file_exists(public_path($suberlogo->oneWitnessImage))) {
            unlink(public_path($suberlogo->oneWitnessImage));
        }
    
        if ($suberlogo->twoWitnessImage && file_exists(public_path($suberlogo->twoWitnessImage))) {
            unlink(public_path($suberlogo->twoWitnessImage));
        }
    
        if ($suberlogo->threeWitnessImage && file_exists(public_path($suberlogo->threeWitnessImage))) {
            unlink(public_path($suberlogo->threeWitnessImage));
        }

        if ($suberlogo->fourWitnessImage && file_exists(public_path($suberlogo->fourWitnessImage))) {
            unlink(public_path($suberlogo->fourWitnessImage));
        }

        if ($suberlogo->fiveWitnessImage && file_exists(public_path($suberlogo->fiveWitnessImage))) {
            unlink(public_path($suberlogo->fiveWitnessImage));
        }
    
        // Tirtir xogta record-ka database-ka
        $suberlogo->delete();

        return redirect()->route("admin.Suberlogo.index")->with('success', 'Suberlogo deleted successfully');


    }

    public function Document(Request $request, $id){
        $suber = Suberloogo::find($id);

        

        $pdf = PDF::loadView('pdf.suberlogo', compact('suber'))->setPaper('A4', 'portrait');

        return $pdf->stream('Xogtasuberlogo' .'  '. $suber->ownerName. '.pdf');

    }
}
