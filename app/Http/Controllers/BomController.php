<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Part;
use App\Models\Subpart;
use Illuminate\Http\Request;

class BomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    $query = Bom::with(['part', 'subpart']);

    if ($request->has('search') && $request->search != '') {
        $query->whereHas('part', function($q) use ($request) {
            $q->where('part_id->namapart', 'like', '%' . $request->search . '%');
        });
    }

    $bom = BOM::with('part.models.customers', 'part.subpart')->get();


    return view('bom.bom-board', compact('bom'));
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

        return view('bom.bom-tambah', compact('part', 'subpart'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'part_id' => 'required|exists:part,id',
            'subpart_id' => 'exists:subpart,id',
            'qty_sub' => 'required|string|max:255',
        ]);

        Bom::create($validated);

        return redirect('/bom/bom-board')->with('toast_success', 'Data BOM berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bom  $bom
     * @return \Illuminate\Http\Response
     */
    public function show(Bom $bom)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bom  $bom
     * @return \Illuminate\Http\Response
     */
    public function edit(Bom $bom)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Bom  $bom
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Bom $bom)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bom  $bom
     * @return \Illuminate\Http\Response
     */
    public function destroy( $id)
    {
        $bom = Bom::find($id);
        if ($bom) {
            $bom->delete();
            return redirect('/bom/bom-board')->with('toast_success', 'Data Berhasil di Hapus');
        } else {
            return redirect('/bom/bom-board')->with('toast_error', 'Data tidak ditemukan');
        }
    }

}
