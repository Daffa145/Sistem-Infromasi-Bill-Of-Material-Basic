@extends('layouts.main')

@section('container')
<div class="d-flex justify-content-center align-items-center mt-4">
    <div class="card ms-3 " style="width: 65rem; height: 33rem; ">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 ms-4 me-4 border-bottom">
            <h1 class="h3">Edit Data Subpart</h1>
            <div class="d-flex align-items-center">
                <div class="container-fluid col-4 me-5">
                    <a href="/subpart/subpart-board" class="btn btn-outline-danger ms-2"-><i class="bi bi-x"></i></a>
                </div>
            </div>
        </div>
        <div class="card-body text-centertable-responsive"
            style=" overflow-x: auto; overflow-y: auto; overflow-y: auto; font-size:12.5px;">   
            
    
            <form action="{{ route('subpart-board.update', $editsubpart->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <div class="input-group col-md-3 file-input">
                    <label for="image" class="input-group-text">Gambar SubPart:</label>
                    <input type="file" class="form-control" id="image" name="image" />
                </div>
                
                <div class="input-group mt-3 mb-3 col-md-3">
                    <span class="input-group-text">Nomor Subpart</span>
                    <input type="text" id="nomor" name="nomor" class="form-control" placeholder="Nomor Subpart"
                        value="{{ $editsubpart->nomor }}">
                </div>
                <div class="input-group mb-3 col-md-3">
                    <span class="input-group-text">Nama Subpart</span>
                    <input id="nama" name="nama" class="form-control" placeholder="Nama Subpart"
                        value="{{ $editsubpart->nama }}">
                </div>
               
                {{-- <div class="input-group mb-3 col-md-3">
                    <span class="input-group-text">Qty Sub</span>
                    <input id="qty_sub" name="qty_sub" class="form-control" placeholder="Qty Sub"
                        value="{{ $editsubpart->qty_sub }}">
                </div> --}}
               
            <div class="col-2 ms-5">
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>
@include('sweetalert::alert')
@endsection
