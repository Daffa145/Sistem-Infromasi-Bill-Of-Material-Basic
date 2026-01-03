<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
    
        $dtCustomer = Customers::when($search, function ($query) use ($search) {
            $query
                ->Where('nama', 'like', "%{$search}%")
                ->orWhere('alamat1', 'like', "%{$search}%")
                ->orWhere('alamat2', 'like', "%{$search}%")
                ->orWhere('provinsi', 'like', "%{$search}%")
                ->orWhere('kontak', 'like', "%{$search}%")
                ->orWhere('telepon', 'like', "%{$search}%")
                ->orWhere('fax', 'like', "%{$search}%");
        })->orderBy('id', 'asc')->get(); // Ganti paginate() dengan get()
    
        // Menambahkan nomor urut
        $dtCustomer->transform(function ($item, $index) use ($request) {
            $item->no_urut = $index + 1; // Menggunakan index untuk nomor urut
            return $item;
        });
    
        return view('custdashboard/customer', compact('dtCustomer'));
    }


        // $dtCustomer = Customers::orderBy('id', 'asc')->paginate(5);
        // $dtCustomer->getCollection()->transform(function ($item, $index) use ($request, $dtCustomer) {
        //     $item->no_urut = ($request->input('page', 1) - 1) * $dtCustomer->perPage() + $index + 1;
        //     return $item;
        // });
        // return view('custdashboard/customer', compact('dtCustomer'));
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('custdashboard.tambahcust');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        Customers::create([
            'nama' => $request->nama,
            'alamat1' => $request->alamat1,
            'alamat2' => $request->alamat2,
            'provinsi' => $request->provinsi,
            'kontak' => $request->kontak,
            'telepon' => $request->telepon,
            'fax' => $request->fax,
        ]);

        return redirect('/custdashboard/customer')->with('toast_success', 'Data Berhasil Tersimpan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Customers  $customers
     * @return \Illuminate\Http\Response
     */
    public function show(Customers $customers)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Customers  $customers
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $dtCustomers = Customers::findorfail($id);
        return view('custdashboard/editcust', compact('dtCustomers'));
    }

    public function update(Request $request, $id)
    {
        $dtCustomers = Customers::findOrFail($id);
        $dtCustomers->nama = $request->nama;
        $dtCustomers->alamat1 = $request->alamat1;
        $dtCustomers->alamat2 = $request->alamat2;
        $dtCustomers->provinsi = $request->provinsi;
        $dtCustomers->kontak = $request->kontak;
        $dtCustomers->telepon= $request->telepon;
        $dtCustomers->fax = $request->fax;
        $dtCustomers->save();

        return redirect('/custdashboard/customer')->with('toast_success', 'Data Berhasil di Perbaharui');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Customers  $customers
     * @return \Illuminate\Http\Response
     */
    public function destroy(Customers $customers, $id)
    {

        $customer = Customers::find($id);
        if ($customer) {
            $customer->delete();
            return redirect('/custdashboard/customer')->with('toast_success', 'Data Berhasil di Hapus');
        } else {
            return redirect('/custdashboard/customer')->with('toast_error', 'Data tidak ditemukan');
        }
    }
}
