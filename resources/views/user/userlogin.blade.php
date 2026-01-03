@extends('layouts.main')

@section('container')
    {{-- <div class="card mt-5 ms-3" style="width: 65rem; height: 33rem; "> --}}
    <div class="d-flex justify-content-center">
        <div class="card col-12 col-md-8  justify-content-center mt-5 ">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Daftar Akun User</h1>
            </div>

            <div class="float-left mr-3 mt-3 d-inline-block">
                <a class="btn btn-success btn-sm ms-5 shadow-sm" href="/register" role="button"><i
                        class="bi bi-plus-lg"></i>Tambah Akun</a>
            </div>

            <div class="card-body  mt-3">
                <table class="table table-striped  table-bordered text-center">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $item)
                            <tr>
                                <td class="col-md-1">{{ $item->no_urut }}</td>
                                <td class="col-md-1">{{ ucfirst($item->name) }}</td>
                                <td class="col-md-1">{{ ucfirst($item->email) }}</td>
                                <td class="col-md-2">{{ $item->role }}</a></td>
                                <td class="col-2">
                                    {{-- <a  href="/editakun/{{ $item->id }}"><i class="bi bi-pencil-fill" style="color:rgb(248, 248, 14);"></i></i></a> 
                                | --}}
                                    <a href="{{ url('delete', $item->id) }}"><i class="bi bi-trash3-fill"
                                            style="color:rgb(248, 14, 14);"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>


    @include('sweetalert::alert')
@endsection
