@extends('layouts.main')

@section('container')
<div class="d-flex mt-2 justify-content-center align-items-center ">
    <div class="card col-18 col-md-12">
        <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-3 me-3 border-bottom">
        <h1 class="h3">Proses-(BOM)</h1>
    </div>

    <div class="d-flex align-items-center">
        @if (auth()->user()->role == 'admin')
            <a class="btn btn btn-outline-success btn-sm ms-5" href="/proses/tambah-proses" role="button"><i
                    class="bi bi-clipboard2-plus-fill"></i> Tambah</a>
        @endif
        <div class="container-fluid col-6 col-md-4 mb-1 me-5 mt-2">
            <form class="d-flex" action="/proses/board" method="get" role="search">
                <input class="form-control me-2" type="search" name="search" placeholder="Search"
                    aria-label="Search">
                <button class="btn btn-outline-success" type="submit">search</button>
                <a href="/proses/board" class="btn btn-outline-danger ms-2"><i class="bi bi-x"></i></a>
            </form>
        </div>
    </div>

            <div class="card-body m-5 mt-3">
                <div class="table" style="max-height: 360px; overflow-y: auto; overflow-x: auto;">
                    <table class="table-striped-columns text-center"
                        style="width: 100%; min-width: 1600px; max-height: 2100px; ">
                        <thead style="position: sticky; top: 0; background-color: white; z-index: 10;">
                            <tr>
                                <th>NO.</th>
                                <th>MODEL</th>
                                <th>NO. ASSY</th>
                                <th>NAMA ASSY</th>
                                <th>NO. SUB PART</th>
                                <th>NAMA SUB PART</th>
                                <th>MESIN</th>
                                <th>NOPROS</th>
                                <th>PROSES</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($proses as $item)
                                    <tr>
                                        <td class="">{{ $loop->iteration }}</td>
                                        <td class="col-xs-5">{{ ucfirst($item->part ? $item->part->models->nama : '-') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->part ? $item->part->no_part : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->part ? $item->part->namapart : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->subpart ? $item->subpart->nomor : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->subpart ? $item->subpart->nama : '') }}</td>
                                        <td class="col-xs-1">{{ $item->mesin }}</td>
                                        <td class="col-xs-1">{{ $item->nopros }}</td>
                                        <td class="col-md-2">{{ $item->proses }}</td>
                                        @if (auth()->user()->role == 'admin')
                                        <td class="col-md-2 d-flex justify-content-start gap-2 mt-1 pb-2">
                                             <a href="/edit-proses/{{ $item->id }}" class="btn btn-outline-warning"><i
                                                    class="bi bi-pencil-fill mb-1" style=" float: left;"></i></a>
                                            <form action="{{ route('proses.delete', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm"><i
                                                        class="bi bi-trash3-fill"></i></button>
                                            </form>
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
        </div>
    </div>
    

    <style>
        p, td, th{
            font-size: 14px;
            font-family: 'poppins'
        }
    </style>
@endsection
