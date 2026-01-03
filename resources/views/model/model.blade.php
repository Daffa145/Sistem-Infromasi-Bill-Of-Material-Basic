@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-18 col-md-12 mt-4">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Data Model
            </div>

            <div class="d-flex align-items-center">
                @if (auth()->user()->role == 'admin')
                    <a class="btn btn-outline-success btn-sm ms-5" href="/model/tambah-models" role="button"><i
                            class="bi bi-clipboard2-plus-fill"></i> Tambah</a>
                @endif

                <div class="container-fluid col-6 col-md-4 mb-1 me-5 mt-2">
                    <form class="d-flex" action="/model/model" method="get" role="search">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search"
                            aria-label="Search">
                        <a href="/model/model" class="btn btn-outline-danger ms-2"><i class="bi bi-x"></i></a>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive" style="max-height: 360px; overflow-y: auto; overflow-x: auto;">
                    <table class="table text-center" style="width: 100%; min-width: 100px;">
                        <thead style="position: sticky; top: 0; background-color: white; z-index: 10;">
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Model</th>
                                <th scope="col">No Dokumen</th>
                                @if (auth()->user()->role == 'admin')
                                    <th scope="col">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dtModels as $item)
                                <tr>
                                    <td class="col-xxl-1">{{ $item->no_urut }}</td>
                                    <td class="col-md-3">
                                        {{ $item->customers ? ucfirst($item->customers->nama) : '-' }}
                                    </td>
                                    <td class="col-md-4">{{ ucfirst($item->nama) }}</td>
                                    <td class="col-md-3">{{ $item->no_dokumen }}</td>

                                    @if (auth()->user()->role == 'admin')
                                        <td class="col-xxl-1 d-flex justify-content-start gap-2 mt-2 pb-2 ">
                                            <a href="/edit-model/{{ $item->id }}" class="btn btn-outline-warning"><i
                                                    class="bi bi-pencil-fill"></i></a>
                                            <form action="{{ route('model.delete', $item->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger"><i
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
            @include('sweetalert::alert')
        </div>
    </div>
    @endsection
