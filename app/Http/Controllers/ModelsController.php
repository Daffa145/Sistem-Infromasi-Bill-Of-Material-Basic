<?php

namespace App\Http\Controllers;

use App\Models\Models;
use App\Models\Customers;
use Illuminate\Http\Request;

class ModelsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $search = $request->input('search');

        $dtModels = Models::with('customers')
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_dokumen', 'like', "%{$search}%")
                    ->orWhereHas('customers', function ($query) use ($search) {
                        $query->where('id_customer', 'like', "%{$search}%");
                    });
            })->orderBy('id', 'asc')->get(); // Ganti paginate() dengan get()
    
            // Menambahkan nomor urut
            $dtModels->transform(function ($item, $index) use ($request) {
                $item->no_urut = $index + 1; // Menggunakan index untuk nomor urut
                return $item;
            });
        return view('model.model', compact('dtModels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customers::all();
        return view('model.tambah-models', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Models::create([
            'nama' => $request->nama,
            'no_dokumen' => $request->no_dokumen,
            'customer_id' => $request->customer_id,
        ]);
        return redirect('model/model')->with('toast_success', 'Data Berhasil Tersimpan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $dtModels = Models::findOrFail($id);
        $customers = Customers::all();
        return view('model.edit-model', compact('dtModels', 'customers'));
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
        $dtModels = Models::findOrFail($id);
        $request->validate([
            'nama' => 'required',
            'no_dokumen' => 'required',
        ]);
        $dtModels->update([
            'nama' => $request->nama,
            'no_dokumen' => $request->no_dokumen,
        ]);
        return redirect('/model/model')->with('toast_success', 'Data Berhasil TerUbah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $dtModels = Models::find($id);
        if ($dtModels) {
            $dtModels->delete();
            return redirect('/model/model')->with('toast_success', 'Data Berhasil di Hapus');
        } else {
            return redirect('/model/model')->with('error', 'Data tidak ditemukan');
        }
    }


    public function getModelsByCustomer($customer_id)
    {
        $models = Models::where('customer_id', $customer_id)->get();
        return response()->json($models);
    }
}
