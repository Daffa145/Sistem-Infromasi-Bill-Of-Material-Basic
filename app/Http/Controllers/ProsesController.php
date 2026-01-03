<?php

namespace App\Http\Controllers;

use App\Models\Proses;
use App\Models\Part;
use App\Models\Subpart;
use App\Models\Models;
use Illuminate\Http\Request;

class ProsesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $part = Part::all();
        $subpart = Subpart::all();
        
        $proses = Proses::with('part.models', 'subpart')
            ->when($search, function ($query, $search) {
                $query->where('mesin', 'like', "%{$search}%")
                    ->orWhere('nopros', 'like', "%{$search}%")
                    ->orWhere('proses', 'like', "%{$search}%")
                    ->orWhereHas('part', function ($q) use ($search) {
                        $q->where('namapart', 'like', "%{$search}%")
                          ->orWhereHas('models', function ($modelQuery) use ($search) {
                              $modelQuery->where('nama', 'like', "%{$search}%");
                          });
                    })
                    ->orWhereHas('subpart', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })
            ->oldest() // Tambahkan ini untuk mengurutkan dari yang pertama kali dibuat
            ->get();
        


        return view('proses.board', compact('part', 'subpart', 'proses'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */



    public function create()
    {
        $part = Part::all();
        $subpart = Subpart::all();
        return view('proses.tambah-proses', compact('part', 'subpart'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $part_id = Part::all();
        $subpart_id = Subpart::all();

        $proses = new Proses;
        $proses->mesin = $request->mesin;
        $proses->nopros = $request->nopros;
        $proses->proses = $request->proses;
        $proses->part_id = $request->part_id;
        $proses->subpart_id = $request->subpart_id;
        $proses->save();

        return redirect()->back()->with([
            'toast_success' => 'Data Berhasil Tersimpan',
            'part_id' => $part_id,
            'subpart_id' => $subpart_id,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Proses  $proses
     * @return \Illuminate\Http\Response
     */
    public function show(Proses $proses)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Proses  $proses
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $part = Part::all();
        $subpart = Subpart::all();
        $proses = Proses::findOrFail($id);
        return view('proses.edit-proses', compact('proses','part','subpart'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Proses  $proses
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $proses = Proses::findorfail($id);
        $proses->mesin = $request->mesin;
        $proses->nopros = $request->nopros;
        $proses->proses = $request->proses;
        $proses->part_id = $request->part_id;
        $proses->subpart_id = $request->subpart_id;
        $proses->save();

        return redirect()->back()->with('toast_success', 'Data Berhasil Terubah');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Proses  $proses
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $proses = Proses::find($id);
        if ($proses) {
            $proses->delete();
            return redirect('/proses/board')->with('toast_success', 'Data Berhasil di Hapus');
        } else {
            return redirect('/proses/board')->with('toast_error', 'Data tidak ditemukan');
        }
    }

    // app/Http/Controllers/ProsesController.php
    public function generatePDF()
    {
        $proses = Proses::all(); // Ambil data yang diperlukan
        return view('proses.pdf', compact('proses')); // Ganti 'proses.pdf' dengan nama view yang sesuai
    }

}
