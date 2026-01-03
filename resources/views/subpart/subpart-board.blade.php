@extends('layouts.main')

@section('container')
<div class="d-flex mt-2 justify-content-center align-items-center ">
    <div class="card col-18 col-md-12">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-3 me-3 border-bottom">
                <h1 class="h3">Subpart</h1>
            </div>

            <div class="d-flex align-items-center">
                @if (auth()->user()->role == 'admin')
                    <a class="btn btn btn-outline-success btn-sm ms-5" href="/subpart/subpart-tambah" role="button"><i class="bi bi-clipboard2-plus-fill"></i></a>
                @endif
                <div class="container-fluid col-6 col-md-4 mb-1 me-5 mt-2">
                    <form class="d-flex" action="/subpart/subpart-board" method="get" role="search">
                      <input class="form-control me-2" type="search" name="search" placeholder="Search" aria-label="Search">
                      <button class="btn btn-outline-success" type="submit">search</button>
                      <a href="/subpart/subpart-board" class="btn btn-outline-danger ms-2"><i class="bi bi-x"></i></a>
                    </form>
                </div>
            </div>

            <div class="card-body m-5 mt-2">
                <div class="table-responsive" style="max-height: 340px; overflow-y: auto; overflow-x: auto;">
                <table class="table mt-2">
                    <thead class="fs-6 text-center">
                        <tr>
                            <th scope="col-md-4">No.</th>
                            <th scope="col-md-4">GAMBAR SUB PART</th>
                            <th scope="col-md-4">NO. SUB PART</th>
                            <th scope="col-md-4">NAMA SUB PART</th>
                            <th scope="col-md-4">opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($subpart->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">Data Tidak Tersedia</td>
                        </tr>
                    @endif
                        @foreach ($subpart as $item )
                            <tr class="text-center">
                                <th class="col-1">{{ $loop->iteration }}</th> <!-- Perbaikan di sini -->
                                <td class="">
                                    @if ($item->image)
                                        <img src="{{ asset('public/' . $item->image) }}" width="80" height="80">
                                    @endif
                                </td>
                                <td>{{ $item->nomor }}</td>
                                <td>{{ $item->nama }}</td>
                                <td class="col-xxl-1 d-flex justify-content-start gap-2 mt-2 pb-5">
                                    @if (auth()->user()->role == 'admin')
                                        <a href="/subpart-edit/{{ $item->id }}" class="btn btn-outline-warning"><i
                                                class="bi bi-pencil-fill"></i></a>
                                                <form action="{{ route('subpart.delete', $item->id) }}" method="post"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                                
                                                
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    
        </div>

    </div>
@include('sweetalert::alert')
@endsection
