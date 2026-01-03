@extends('layouts.main')

@section('container')
    {{-- <div class="card mt-4 ms-3" style="width: 65rem; height: 33rem;"> --}}
    <div class="d-flex justify-content-center">
        <div class="card col-16 col-md-12 mt-4  ">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Tambah Proses</h1>
                <div class="d-flex align-items-center">
                    <div class="container-fluid col-4 me-5">
                        <a href="/proses/board" class="btn btn-outline-danger ms-2"-><i class="bi bi-x"></i></a>
                    </div>
                </div>
            </div>
            <div class="card-body text-center table-responsive"
                style="overflow-x: auto; overflow-y: auto; font-size:12.5px;">
                <form action="/tambah-proses/" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="ms-3 me-3 mt-3">
                        <div class="mb-3">
                            <select id="part_id" class="form-select select2" style="width: 100%;" name="part_id">
                                <option value="">Pilih Part</option>
                                @foreach ($part as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->namapart }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <select id="subpart_id" class="form-select select2" style="width: 100%;" name="subpart_id">
                                <option value="">Pilih Subpart</option>
                                @foreach ($subpart as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Mesin</span>
                        <input id="mesin" name="mesin" class="form-control" placeholder="Mesin" />
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">NoPros</span>
                        <input id="nopros" name="nopros" class="form-control" placeholder="NoPros" />
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Process</span>
                        {{-- <textarea id="process" name="process" class="form-control" placeholder="Process" rows="8"></textarea> --}}
                        <input id="proses" name="proses" class="form-control" placeholder="Proses" />
                    </div>
                    <div class="d-flex">
                        <div class="me-3">
                            <button type="submit" class="btn btn-outline-success">Simpan</button>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    </div>


    
    @include('sweetalert::alert')
    @stack('js')
    <script>
        $(document).ready(function () {
            $('.select2').select2();
        });
    </script>
@endsection
