<?php

namespace App\Http\Controllers\Cadayn;

use App\Models\CadaynDhul;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class CadaynDhulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $Cadayns = CadaynDhul::orderBy("id","desc")->paginate(5);
        return view("admin.CadaynDhul.index",compact('Cadayns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //


        return view("admin.CadaynDhul.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $request->validate([
            "Tix"=>'required|numeric|min:0',
            "NumberkaMulkiilayaasha"=>'required',
            "NumberkaMarkhaatiyaasha"=>"required",
            "name1"=>"required",
            "phone1"=>"required",
            "image1"=>"nullable",
            "name2"=>"nullable",
                     "phone2"=>"nullable",
            "image2"=>"nullable",
             "name3"=>"nullable",
            "phone3"=>"nullable",
            "image3"=>"nullable",
            "name4"=>"nullable",
            "phone4"=>"nullable",
            "image4"=>"nullable",
            "name5"=>"nullable",
            "phone5"=>"nullable",
            "image5"=>"nullable",

            "magaalada"=>"required",
            "Xafadda"=>"required",
            "Laanta"=>"required",
            "Zone"=>"required",
            "width"=>"required",
            "height"=>"required",

            "Type"=>"required",
            "qolalka"=>"nullable",
            "suuliyaasha"=>"nullable",
            "jikooyinka"=>"nullable",
            "Deyr"=>"nullable",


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
            "DateNotaayoCadayn" => "required|date",



        ]);
        $cadayn = new CadaynDhul();
        $cadayn->Tix = $request->Tix;
        $cadayn->NumberkaMulkiilayaasha = $request->NumberkaMulkiilayaasha;
        $cadayn->NumberkaMarkhaatiyaasha= $request->NumberkaMarkhaatiyaasha;


        $cadayn->name1 = $request->name1;
        $cadayn->phone1 = $request->phone1;
       
        $cadayn->name2 = $request->name2;
        $cadayn->phone2 = $request->phone2;
       
        $cadayn->name3 = $request->name3;
        $cadayn->phone3 = $request->phone3;
     
        $cadayn->name4 = $request->name4;
        $cadayn->phone4 = $request->phone4;
        
        $cadayn->name5 = $request->name5;
        $cadayn->phone5 = $request->phone5;
       
        $cadayn->magaalada = $request->magaalada;
        $cadayn->Xafadda = $request->Xafadda;
        $cadayn->Laanta = $request->Laanta;
        $cadayn->Zone = $request->Zone;
        $cadayn->width = $request->width;
        $cadayn->height = $request->height;
        $cadayn->Area= $request->width * $request->height;
        $cadayn->Type = $request->Type;
        $cadayn->qolalka = $request->qolalka;
        $cadayn->suuliyaasha = $request->suuliyaasha;
        $cadayn->jikooyinka = $request->jikooyinka;
        $cadayn->Deyr = $request->Deyr;
        $cadayn->QiimahaNootaayada = $request->QiimahaNootaayada;
        $cadayn->DateNotaayoCadayn = $request->DateNotaayoCadayn;
        $cadayn->oneWitnessName = $request->oneWitnessName;
        $cadayn->oneWitnessPhone = $request->oneWitnessPhone;
       
        $cadayn->oneWitnessAddress = $request->oneWitnessAddress;
        $cadayn->oneWitnessDocument = $request->oneWitnessDocument;
        $cadayn->twoWitnessName = $request->twoWitnessName;
        $cadayn->twoWitnessPhone = $request->twoWitnessPhone;
       
        $cadayn->twoWitnessAddress = $request->twoWitnessAddress;
        $cadayn->twoWitnessDocument = $request->twoWitnessDocument;
        $cadayn->threeWitnessName = $request->threeWitnessName;
        $cadayn->threeWitnessPhone = $request->threeWitnessPhone;
       
        $cadayn->threeWitnessAddress = $request->threeWitnessAddress;
        $cadayn->threeWitnessDocument = $request->threeWitnessDocument;
        $cadayn->fourWitnessName = $request->fourWitnessName;
        $cadayn->fourWitnessPhone = $request->fourWitnessPhone;
      
        $cadayn->fourWitnessAddress = $request->fourWitnessAddress;
        $cadayn->fourWitnessDocument = $request->fourWitnessDocument;
        $cadayn->fiveWitnessName = $request->fiveWitnessName;
        $cadayn->fiveWitnessPhone = $request->fiveWitnessPhone;
      
        $cadayn->fiveWitnessAddress = $request->fiveWitnessAddress;
        $cadayn->fiveWitnessDocument = $request->fiveWitnessDocument;

        if ($request->hasFile('image1')) {
            $cadayn->image1 = $this->saveImage($request->file('image1'), 'mulkiyadda');
        }

        if ($request->hasFile('image2')) {
            $cadayn->image2= $this->saveImage($request->file('image2'), 'mulkiyadda');
        }


        if ($request->hasFile('image3')) {
            $cadayn->image3= $this->saveImage($request->file('image3'), 'mulkiyadda');
        }


        if ($request->hasFile('image4')) {
            $cadayn->image4= $this->saveImage($request->file('image4'), 'mulkiyadda');
        }

        if ($request->hasFile('image5')) {
            $cadayn->image5= $this->saveImage($request->file('image5'), 'mulkiyadda');
        }
    

    
        
    
        if ($request->hasFile('oneWitnessImage')) {
            $cadayn->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }
    
        if ($request->hasFile('twoWitnessImage')) {
            $cadayn->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }
    
        
        if ($request->hasFile('threeWitnessImage')) {
            $cadayn->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }
    
        if ($request->hasFile('fourWitnessImage')) {
            $cadayn->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }
    
    
        if ($request->hasFile('fiveWitnessImage')) {
            $cadayn->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }


        $cadayn->save();

        return redirect()->route("admin.CadaynDhul.index")->with('success', 'Cadayn Dhul added successfully.');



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
        $cadayn = CadaynDhul::find($id);

        return view('admin.CadaynDhul.edit', compact('cadayn'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            "Tix"=>'required|numeric|min:0',
             "NumberkaMulkiilayaasha"=>'required',
            
             "NumberkaMarkhaatiyaasha"=>"required",
            "name1"=>"required",
            "phone1"=>"required",
            "image1"=>"nullable",
            "name2"=>"nullable",
                     "phone2"=>"nullable",
            "image2"=>"nullable",
             "name3"=>"nullable",
            "phone3"=>"nullable",
            "image3"=>"nullable",
            "name4"=>"nullable",
            "phone4"=>"nullable",
            "image4"=>"nullable",
            "name5"=>"nullable",
            "phone5"=>"nullable",
            "image5"=>"nullable",

            "magaalada"=>"required",
            "Xafadda"=>"required",
            "Laanta"=>"required",
            "Zone"=>"required",
            "width"=>"required",
            "height"=>"required",

            "Type"=>"required",
            "qolalka"=>"nullable",
            "suuliyaasha"=>"nullable",
            "jikooyinka"=>"nullable",
            "Deyr"=>"nullable",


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
            "DateNotaayoCadayn" => "required|date",



        ]);

        $cadayn = CadaynDhul::find($id);
        $cadayn->Tix = $request->Tix;
        $cadayn->NumberkaMulkiilayaasha = $request->NumberkaMulkiilayaasha;
        $cadayn->NumberkaMarkhaatiyaasha= $request->NumberkaMarkhaatiyaasha;
        $cadayn->name1 = $request->name1;
        $cadayn->phone1 = $request->phone1;
       
        $cadayn->name2 = $request->name2;
        $cadayn->phone2 = $request->phone2;
       
        $cadayn->name3 = $request->name3;
        $cadayn->phone3 = $request->phone3;
     
        $cadayn->name4 = $request->name4;
        $cadayn->phone4 = $request->phone4;
        
        $cadayn->name5 = $request->name5;
        $cadayn->phone5 = $request->phone5;
       
        $cadayn->magaalada = $request->magaalada;
        $cadayn->Xafadda = $request->Xafadda;
        $cadayn->Laanta = $request->Laanta;
        $cadayn->Zone = $request->Zone;
        $cadayn->width = $request->width;
        $cadayn->height = $request->height;
        $cadayn->Area= $request->width * $request->height;
        $cadayn->Type = $request->Type;
        $cadayn->qolalka = $request->qolalka;
        $cadayn->suuliyaasha = $request->suuliyaasha;
        $cadayn->jikooyinka = $request->jikooyinka;
        $cadayn->Deyr = $request->Deyr;
        $cadayn->QiimahaNootaayada = $request->QiimahaNootaayada;
        $cadayn->DateNotaayoCadayn = $request->DateNotaayoCadayn;
        $cadayn->oneWitnessName = $request->oneWitnessName;
        $cadayn->oneWitnessPhone = $request->oneWitnessPhone;
       
        $cadayn->oneWitnessAddress = $request->oneWitnessAddress;
        $cadayn->oneWitnessDocument = $request->oneWitnessDocument;
        $cadayn->twoWitnessName = $request->twoWitnessName;
        $cadayn->twoWitnessPhone = $request->twoWitnessPhone;
       
        $cadayn->twoWitnessAddress = $request->twoWitnessAddress;
        $cadayn->twoWitnessDocument = $request->twoWitnessDocument;
        $cadayn->threeWitnessName = $request->threeWitnessName;
        $cadayn->threeWitnessPhone = $request->threeWitnessPhone;
       
        $cadayn->threeWitnessAddress = $request->threeWitnessAddress;
        $cadayn->threeWitnessDocument = $request->threeWitnessDocument;
        $cadayn->fourWitnessName = $request->fourWitnessName;
        $cadayn->fourWitnessPhone = $request->fourWitnessPhone;
      
        $cadayn->fourWitnessAddress = $request->fourWitnessAddress;
        $cadayn->fourWitnessDocument = $request->fourWitnessDocument;
        $cadayn->fiveWitnessName = $request->fiveWitnessName;
        $cadayn->fiveWitnessPhone = $request->fiveWitnessPhone;
      
        $cadayn->fiveWitnessAddress = $request->fiveWitnessAddress;
        $cadayn->fiveWitnessDocument = $request->fiveWitnessDocument;


        if ($request->hasFile('image1')) {
            $this->deleteImage($cadayn->image1);
            $cadayn->image1 = $this->saveImage($request->file('image1'), 'mulkiyadda');
        }

        if ($request->hasFile('image2')) {
            $this->deleteImage($cadayn->image2);
            $cadayn->image2 = $this->saveImage($request->file('image2'), 'mulkiyadda');
        }

        if ($request->hasFile('image3')) {
            $this->deleteImage($cadayn->image3);
            $cadayn->image3 = $this->saveImage($request->file('image3'), 'mulkiyadda');
        }


        if ($request->hasFile('image4')) {
            $this->deleteImage($cadayn->image4);
            $cadayn->image4 = $this->saveImage($request->file('image4'), 'mulkiyadda');
        }

        if ($request->hasFile('image5')) {
            $this->deleteImage($cadayn->image5);
            $cadayn->image5 = $this->saveImage($request->file('image5'), 'mulkiyadda');
        }




       

        if ($request->hasFile('oneWitnessImage')) {
            $this->deleteImage($cadayn->oneWitnessImage);
            $cadayn->oneWitnessImage = $this->saveImage($request->file('oneWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('twoWitnessImage')) {
            $this->deleteImage($cadayn->twoWitnessImage);
            $cadayn->twoWitnessImage = $this->saveImage($request->file('twoWitnessImage'), 'witnesses');
        }

        
        if ($request->hasFile('threeWitnessImage')) {
            $this->deleteImage($cadayn->threeWitnessImage);
            $cadayn->threeWitnessImage = $this->saveImage($request->file('threeWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fourWitnessImage')) {
            $this->deleteImage($cadayn->fourWitnessImage);
            $cadayn->fourWitnessImage = $this->saveImage($request->file('fourWitnessImage'), 'witnesses');
        }

        if ($request->hasFile('fiveWitnessImage')) {
            $this->deleteImage($cadayn->fiveWitnessImage);
            $cadayn->fiveWitnessImage = $this->saveImage($request->file('fiveWitnessImage'), 'witnesses');
        }

        $cadayn->save();
        return redirect()->route("admin.CadaynDhul.index")->with('success', 'Cadayn updated successfully');




       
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
        $cadayn = CadaynDhul::find($id);
        if ($cadayn->image1 && file_exists(public_path($cadayn->image1))) {
            unlink(public_path($cadayn->image1));
        }

        if ($cadayn->image2 && file_exists(public_path($cadayn->image2))) {
            unlink(public_path($cadayn->image2));
        }


        if ($cadayn->image3 && file_exists(public_path($cadayn->image3))) {
            unlink(public_path($cadayn->image3));
        }


        if ($cadayn->image4 && file_exists(public_path($cadayn->image4))) {
            unlink(public_path($cadayn->image4));
        }


        if ($cadayn->image5 && file_exists(public_path($cadayn->image5))) {
            unlink(public_path($cadayn->image5));
        }
    
       
    
        if ($cadayn->oneWitnessImage && file_exists(public_path($cadayn->oneWitnessImage))) {
            unlink(public_path($cadayn->oneWitnessImage));
        }
    
        if ($cadayn->twoWitnessImage && file_exists(public_path($cadayn->twoWitnessImage))) {
            unlink(public_path($cadayn->twoWitnessImage));
        }
    
        if ($cadayn->threeWitnessImage && file_exists(public_path($cadayn->threeWitnessImage))) {
            unlink(public_path($cadayn->threeWitnessImage));
        }

        if ($cadayn->fourWitnessImage && file_exists(public_path($cadayn->fourWitnessImage))) {
            unlink(public_path($cadayn->fourWitnessImage));
        }

        if ($cadayn->fiveWitnessImage && file_exists(public_path($cadayn->fiveWitnessImage))) {
            unlink(public_path($cadayn->fiveWitnessImage));
        }

        $cadayn->delete();
        return redirect()->route("admin.CadaynDhul.index")->with('success', 'Cadayn deleted successfully');
    }

    public function Document(Request $request, $id){
        $cadayn = CadaynDhul::find($id);

        

        $pdf = PDF::loadView('pdf.CadaynDhul', compact('cadayn'))->setPaper('A4', 'portrait');

        return $pdf->stream('XogtaCadaynDhulamaGuri' .'  '. $cadayn->name. '.pdf');

    }
}
