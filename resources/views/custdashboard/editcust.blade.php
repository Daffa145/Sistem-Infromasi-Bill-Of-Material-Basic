@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center ">
        <div class="card col-16 col-md-12 mt-4">

            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Edit Customer</h1>
            </div>
            <div class="card-body text-centertable-responsive"
                style="overflow-x: auto; overflow-y: auto; max-height: 450px; font-size:12.5px;">

                <form action="{{ route('customer.update', $dtCustomers->id) }}"method="post"
                    class="row g-3 m-2 mt-1 justify-content-center">
                    @csrf
                    @method('PUT')

                    <div class="mb-1">
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Customer"
                            value="{{ $dtCustomers->nama }}">
                    </div>

                    <div class="mb-1">
                        <input type="text" id="alamat1" name="alamat1" class="form-control" placeholder="Alamat 1"
                            value="{{ $dtCustomers->alamat1 }}">
                    </div>
                    <div class="mb-1">
                        <input type="text" id="alamat2" name="alamat2" class="form-control" placeholder="Alamat 2"
                            value="{{ $dtCustomers->alamat2 }}">
                    </div>

                    <div class="mb-1">
                        <input type="text" id="provinsi" name="provinsi" class="form-control" placeholder="Provinsi"
                            value="{{ $dtCustomers->provinsi }}">
                    </div>
                    <div class="mb-1">
                        <input type="text" id="kontak" name="kontak" class="form-control" placeholder="Kontak"
                            value="{{ $dtCustomers->kontak }}">
                    </div>

                    <div class="mb-1">
                        <input type="text" id="telepon" name="telepon" class="form-control" placeholder="Telepon"
                            value="{{ $dtCustomers->telepon }}">
                    </div>
                    <div class="mb-1">
                        <input type="text" id="fax" name="fax" class="form-control" placeholder="Fax"
                            value="{{ $dtCustomers->fax }}">
                    </div>


                    <div class="col-12 mb-1 ms-1">
                        <button type="submit" class="btn btn-outline-primary">Simpan</button>
                    </div>
            </div>
        </div>

    </div>
    </div>

    @include('sweetalert::alert')
@endsection
