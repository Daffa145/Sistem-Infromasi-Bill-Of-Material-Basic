<?php

namespace App\Http\Controllers;

use App\Models\Subpart;
use Illuminate\Http\Request;

class SubpartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
    
        $subpart = Subpart::when($search, function ($query) use ($search) {
            $query->where('nomor', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
        })->orderBy('id', 'asc')->get();
    
        // Tambahkan nomor urut
        $subpart->transform(function ($item, $index) {
            $item->no_urut = $index + 1;
            return $item;
        });
    
        return view('subpart.subpart-board', compact('subpart'));
    }
    

    public function subpartdashboard($id)
    {
        $subpart = Subpart::where('part_id', $id)->get();
        return view('subpart.subpart-dashboard', compact('subpart'));
    }

    public function getsubpart($part_id)
    {
        $subpart = Subpart::where('part_id', $part_id)->get();
        return response()->json($subpart);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('subpart.subpart-tambah');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $subpart = new Subpart;
        $subpart->nama = $request->nama;
        $subpart->nomor = $request->nomor;
        $subpart->qty_sub = $request->qty_sub;

        if ($request->hasFile('image')) {
            $subimg = $request->file('image');
            $namaFile = time() . rand(100, 999) . "." . $subimg->getClientOriginalExtension();
            $subpart->image = $namaFile;
            $subimg->move(public_path() . '/public', $namaFile);
        }
        $subpart->save();


        return redirect()->back()->with([
            'toast_success' => 'Data Berhasil Tersimpan',
            'subpart' => $subpart,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Subpart  $subpart
     * @return \Illuminate\Http\Response
     */
    public function show(Subpart $subpart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Subpart  $subpart
     * @return \Illuminate\Http\Response
     */

     public function edit($id)
     {
         $editsubpart = Subpart::findOrFail($id); // Use findOrFail to handle not found
         return view('subpart.subpart-edit', compact('editsubpart'));
     }
     
     /**
      * Update the specified resource in storage.
      *
      * @param  \Illuminate\Http\Request  $request
      * @param  \App\Models\Subpart  $subpart
      * @return \Illuminate\Http\Response
      */
     public function update(Request $request, Subpart $subpart) // Use Subpart $subpart
     {
         // Validate the request
         $request->validate([
             'nama' => 'required|string|max:255',
             'nomor' => 'required|string|max:255',
             'qty_sub' => 'required|string|max:255',
             'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validate image
         ]);
     
         // Update other fields
         $subpart->update([
             'nama' => $request->nama,
             'nomor' => $request->nomor,
             'supplier_id' => $request->supplier_id,
         ]);
     
         // If there is a new image uploaded
         if ($request->hasFile('image')) {
             // Delete old image if exists
             if ($subpart->image) {
                 $pathGambarLama = public_path('public/' . $subpart->image);
                 if (file_exists($pathGambarLama)) {
                     unlink($pathGambarLama); // Delete old file
                 }
             }
     
             // Save new image
             $subpartImage = $request->file('image');
             $namaFile = time() . rand(100, 999) . "." . $subpartImage->getClientOriginalExtension(); // Get the original extension
             $subpartImage->move(public_path('public'), $namaFile); // Move the file to the public directory
             $subpart->image = $namaFile; // Update the image path
             $subpart->save(); // Save the changes
         }
     
         return redirect('subpart/subpart-board')->with('toast_success', 'Data Berhasil Terubah');
        //  return redirect('/custdashboard/customer')->with('toast_success', 'Data Berhasil di Perbaharui');
        //  return redirect()->back()->with('toast_success', 'Data Berhasil Terubah');


        }
        


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Subpart  $subpart
     * @return \Illuminate\Http\Response
     */
    public function destroy(Subpart $subpart)
    {
        // Cek apakah data memiliki gambar
        if ($subpart->image) {
            $imagePath = public_path('public/' . $subpart->image);
    
            // Hapus file gambar jika ada
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $subpart->delete();
    
        // Redirect ke halaman subpart-dashboard dengan part_id yang sesuai
        return redirect('/subpart/subpart-board')->with('toast_success', 'Data Berhasil Dihapus');
    }

}
