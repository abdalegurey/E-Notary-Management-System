<?php

namespace App\Http\Controllers\Scans;

use App\Models\Scan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class scanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $scans = Scan::orderBy("id","desc")->paginate(5);

        return view("admin.Scan.index", compact("scans"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("admin.Scan.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            "name" => "required|string",
            "phone" => "required|string",
            "Description" => "nullable|string",
            "FilePDForDocs" => 'nullable|file|mimes:pdf,doc,docx|max:1024', // Waxaa la bedelay mimes
            "DateNotaayoScan" => "required|date",
        ]);
    
        $scan = new Scan();
    
        $scan->name = $request->name;
        $scan->phone = $request->phone;
        $scan->Description = $request->Description;
        $scan->DateNotaayoScan = $request->DateNotaayoScan;
    
        if ($request->hasFile("FilePDForDocs")) {
            $file = $request->file("FilePDForDocs");
    
            // Magaca nadiifi si uu ugu habboonaado file name
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->name);
    
            $filename = $safeName . "_" . time() . "_" . $file->getClientOriginalName();
            $file->move(public_path("uploads"), $filename);
            $scan->FilePDForDocs = "uploads/" . $filename;
        }
    
        $scan->save();
    
        return redirect()->route("admin.scan.index")->with("success", "Scan created successfully.");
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
        $scan = Scan::findOrFail($id);
        return view("admin.Scan.edit", compact("scan"));
    }
    public function showFile($id)
{
    $scan = Scan::findOrFail($id);
    $filePath = storage_path("app/public/" . $scan->FilePDForDocs); // Get file path from database
    return response()->file($filePath);  // Return the file as a response to download or view
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation
        $validatedData = $request->validate([
            "name" => "required|string",
            "phone" => "required|string",
            "Description" => "nullable|string",
            "FilePDForDocs" => 'nullable|file|mimes:pdf,doc,docx|max:1024',
            "DateNotaayoScan" => "required|date",
        ]);
    
        // Hel Scan-ka la doonayo
        $scan = Scan::findOrFail($id);
    
        // Cusbooneysii xogta
        $scan->name = $request->name;
        $scan->phone = $request->phone;
        $scan->Description = $request->Description;
        $scan->DateNotaayoScan = $request->DateNotaayoScan;
    
        // Haddii la soo geliyo file cusub
        if ($request->hasFile("FilePDForDocs")) {
            // Tirtir file-ka hore haddii uu jiro
            if (file_exists(public_path($scan->FilePDForDocs))) {
                unlink(public_path($scan->FilePDForDocs));  // Tirtir file hore
            }
    
            // Upload cusub
            $file = $request->file("FilePDForDocs");
    
            // Magaca file-ka nadiifi si uu ugu habboonaado
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->name);
    
            $filename = $safeName . "_" . time() . "_" . $file->getClientOriginalName();
            $file->move(public_path("uploads"), $filename);
            $scan->FilePDForDocs = "uploads/" . $filename;
        }
    
        // Keydi isbedelada
        $scan->save();
    
        // Redirect user
        return redirect()->route("admin.scan.index")->with("success", "Scan updated successfully.");
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Find the scan by ID, or fail if not found
        $scan = Scan::findOrFail($id);
    
        // Delete the file associated with the scan (if exists)
        if ($scan->FilePDForDocs && file_exists(public_path($scan->FilePDForDocs))) {
            unlink(public_path($scan->FilePDForDocs));
        }
    
        // Delete the scan record from the database
        $scan->delete();
    
        // Redirect with a success message
        return redirect()->route('admin.scan.index')->with('success', 'Scan deleted successfully.');
    }

    
    
}
