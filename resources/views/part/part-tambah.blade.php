@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-16 col-md-12 mt-4 ">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Tambah Part</h1>
                <div class="d-flex align-items-center">
                    <div class="container-fluid col-4 me-5">
                        <a href="/part/part-board" class="btn btn-outline-danger ms-2"-><i class="bi bi-x"></i></a>
                    </div>
                </div>
            </div>
            <div class="card-body text-centertable-responsive" style=" overflow-x: auto; overflow-y: auto; font-size:12.5px;">

                <form action="/part-tambah" method="post" class="row g-1 m-5 mt-1 justify-content-center"
                    enctype="multipart/form-data">
                    @csrf
                   

                    <div class="input-group mb-3 col-md-3" style="width: 100%;">
                        <select id="models_id" name="models_id" class="form-control js-example-basic-single fw-semibold" required>
                            <option value="">Pilih Type (Model)</option>
                            @foreach($models as $model)
                                <option value="{{ $model->id }}">
                                    {{ $model->nama }} 
                                    @if($model->customers)
                                        - ({{ $model->customers->nama }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    
                    
                    



                    <div class="input-group mb-3 col-md-3 file-input">
                        <label for="gambar_part1" class="input-group-text">Part:</label>
                        <input type="file" class="form-control" id="gambar_part1" name="gambar_part1">
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Part No</span>
                        <input type="text" id="no_part" name="no_part" class="form-control" placeholder="Nomor Part">
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Part Name</span>
                        <input type="text" id="namapart" name="namapart" class="form-control" placeholder="Nama Part">

                    </div>


                    <div class="d-flex">
                        <div class="me-3">
                            <button type="submit" class="btn btn-outline-success">Simpan</button>
                        </div>
                        <div>
                            <a href="/subpart/subpart-tambah" class="btn btn-outline-primary">subpart <i
                                    class="bi bi-arrow-right-circle"></i></a>
                        </div>
                    </div>
            </div>

            </form>
        </div>
    </div>
    @include('sweetalert::alert')
    @stack('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.js-example-basic-single').select2();
        });
    </script>
    
    @include('sweetalert::alert')
@endsection



{{-- select untuk customer --}}
                    {{-- <div class="input-group mb-3 col-md-3" style="width: 100%;">
                        {{-- <span class="input-group-text">Customer</span> 
                        <select id="customer_id" name="customer_id" class="form-control js-example-basic-single "
                            style="width: 100%;" required>
                            <option value="">Pilih Customer</option>
                            @foreach ($customers as $item)
                                <option class="fw-semibold"value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div> --}}