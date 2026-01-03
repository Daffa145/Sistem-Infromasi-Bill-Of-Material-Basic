<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use App\Models\Part;
use App\Models\Customers;
use App\Models\Models;
use Illuminate\Http\Request;

class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
    
        $dtPart = Part::with('models')->when($search, function ($query) use ($search) {
            $query->where('no_part', 'like', "%{$search}%")
                  ->orWhere('namapart', 'like', "%{$search}%")
                  ->orWhereHas('models', function ($query) use ($search) {
                      $query->where('nama', 'like', '%' . $search . '%');
                  });
        })->orderBy('id', 'asc')->get();
    
        $dtPart->transform(function ($item, $index) {
            $item->no_urut = $index + 1;
            return $item;
        });
    
        $models = Models::all(); // Tambahkan ini jika view butuh dropdown model
        return view('part.part-board', compact('dtPart', 'models'));
    }
    


    public function partboard($id)
    {
        $dtPart = Part::where('customer_id', $id)->get();
        return view('part.part-board2', compact('dtPart'));
    }


    public function partdetail($id)
    {
        $dtPart = Part::where('models_id', $id)->get();
        $customers = Customers::all(); 
        $models = Models::all(); 
        
        return view('part.part-detail', compact('dtPart', 'customers','models'));
    }


    public function partdetail2($id)
    {

        $dtPart = Part::with('models')->findOrFail($id);
        return view('part.part-detail2', compact('dtPart'));
        
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $models = Models::with('customers')->get(); // ambil data model dengan customer
        return view('part.part-tambah', compact('models'));
    }
    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $dtPart = new Part;
        $dtPart->no_part = $request->no_part;
        $dtPart->namapart = $request->namapart;
        $dtPart->models_id = $request->models_id;
    
        if ($request->hasFile('gambar_part1')) {
            $part = $request->file('gambar_part1');
            $namaFile = time() . rand(100, 999) . "." . $part->getClientOriginalExtension();
            $dtPart->gambar_part1 = $namaFile;
            $part->move(public_path() . '/public', $namaFile);
        }
    
        $dtPart->save();
    
        // Ambil ulang seluruh data Part beserta relasi model
        $dtPart = Part::with('models')->get();
        $models = Models::all();
    
        return view('part.part-board', compact('dtPart', 'models'))->with('toast_success', 'Data Berhasil Tersimpan');
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $editPart = Part::find($id);
        return view('part.part-edit', compact('editPart'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $editPart = Part::findOrFail($id);
        $editPart->update([
            'namapart' => $request->namapart,
            'no_part' => $request->no_part,
            'namasubpart' => $request->namasubpart,

        ]);

        // Handle image upload
        if ($request->hasFile('gambar_part1')) {
            // Hapus gambar lama jika perlu
            if ($editPart->gambar_part1) {
                $oldImagePath = public_path('public/' . $editPart->gambar_part1);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath); // Hapus file gambar lama
                }
            }
    
            // Simpan gambar baru
            $part = $request->file('gambar_part1');
            $namaFile = time() . rand(100, 999) . "." . $part->getClientOriginalExtension();
            $part->move(public_path('public'), $namaFile);
            $editPart->gambar_part1 = $namaFile;
            $editPart->save(); // Simpan perubahan gambar
        }
    
        // return redirect()->route('part-detail', $id)->with('toast_success', 'Data Berhasil Terubah');
        return redirect('part/part-board')->with('toast_success', 'Data Berhasil Terubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
{
    $dtPart = Part::find($id);
    if ($dtPart) {
        $dtPart->delete();
        return redirect()->route('part-board')->with('toast_success', 'Data Berhasil di Hapus');
        // return redirect()->route('part-detail', $dtPart->models_id)->with('toast_success', 'Data Berhasil di Hapus');
    }
      
}

public function getAllModels(Request $request)
{
    $search = $request->input('term');

    $query = Models::query();

    if ($search) {
        $query->where('nama', 'like', '%' . $search . '%');
    }

    $models = $query->limit(10)->get(); // Batasi hasil agar lebih ringan

    return response()->json($models);
}



}