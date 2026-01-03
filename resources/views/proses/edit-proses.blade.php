@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-16 col-md-12 mt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-2 border-bottom">
                <h1 class="h3 ms-2">Edit Proses</h1>
                <div class="d-flex align-items-center">
                    <a href="/proses/board" class="btn btn-outline-danger me-2"><i class="bi bi-x"></i></a>
                </div>
            </div>
            <div class="card-body text-center table-responsive" style="overflow-x: auto; font-size:12.5px;">
                <form action="{{ route('detail-proses.update', $proses->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="ms-3 me-3 mt-3">
                        <div class="mb-3">
                            <select id="part_id" class="form-select select2" style="width: 100%;" name="part_id">
                                <option value="">Pilih Part</option>
                                @foreach ($part as $item)
                                    <option value="{{ $item->id }}" {{ $proses->part_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->namapart }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <select id="part_id" class="form-select select2" style="width: 100%;" name="subpart_id">
                                <option value="">Pilih Subpart</option>
                                @foreach ($subpart as $item)
                                    <option value="{{ $item->id }}" {{ $proses->subpart_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                                </select>
                        
                        </div>
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Mesin</span>
                        <input id="mesin" name="mesin" class="form-control" placeholder="Mesin" value="{{ $proses->mesin }}">
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">NoPros</span>
                        <input id="nopros" name="nopros" class="form-control" placeholder="NoPros" value="{{ $proses->nopros }}">
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Process</span>
                        <input id="proses" name="proses" class="form-control" placeholder="Proses" value="{{ $proses->proses }}">
                    </div>
                    <div class="d-flex">
                        <div class="me-3">
                            <button type="submit" class="btn btn-outline-success">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

        </div>
        @include('sweetalert::alert')
    @endsection
