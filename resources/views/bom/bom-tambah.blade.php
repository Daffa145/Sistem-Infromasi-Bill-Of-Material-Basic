@extends('layouts.main')

@section('container')

    <div class="d-flex mt-4 justify-content-center align-items-center">
        <div class="card col-18 col-md-12">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-3 me-3 border-bottom">
                <h1 class="h3">Tambah BOM-Bill Of Material</h1>
            </div>
            <form action="/bom-tambah" method="post" class="row g-1 m-5 mt-1 justify-content-center" enctype="multipart/form-data">
                @csrf            
                <div class="ms-3 me-3 mt-3">
                    <div class="mb-3">
                        <label for="part_id" class="form-label">Pilih Part:</label>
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
                        <label for="subpart_id" class="form-label">Pilih Subpart:</label>
                        <select id="subpart_id" class="form-select select2" style="width: 100%;" name="subpart_id">
                            <option value="">Pilih Subpart</option>
                            @foreach ($subpart as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Qty Sub</span>
                        <input id="qty_sub" name="qty_sub" class="form-control" placeholder="Qty Sub" />
                    </div>
                </div>
                <div class="d-flex">
                    <div class="me-3">
                        <button type="submit" class="btn btn-outline-success">Simpan</button>
                    </div>
                </div>
            </form>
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