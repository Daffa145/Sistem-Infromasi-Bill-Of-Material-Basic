@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center mt-4">
        <div class="card col-16 col-md-12 mt-4  ">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Process</h1>
                <div class="d-flex align-items-center me-5">
                    <div class=" d-flex container-fluid col-4 me-5">
                        <a href="{{ route('proses.pdf') }}" class="btn btn-outline-warning"><i class="bi bi-filetype-pdf"></i></a>
                        <a href="/proses/board" class="btn btn-outline-danger ms-2"-><i class="bi bi-x"></i></a>
                    </div>
                </div>
            </div>

            @if (auth()->user()->role == 'admin')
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
                                        <td class="col-xs-5">{{ ucfirst($item->models ? $item->models->nama : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->part ? $item->part->no_part : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->part ? $item->part->namapart : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->subpart ? $item->subpart->nomor : '') }}</td>
                                        <td class="col-xs-6">{{ ucfirst($item->subpart ? $item->subpart->nama : '') }}</td>
                                        <td class="col-xs-1">{{ $item->mesin }}</td>
                                        <td class="col-xs-1">{{ $item->nopros }}</td>
                                        <td class="col-md-2">{{ $item->proses }}</td>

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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
            </div>
            @endif

            @if (auth()->user()->role == 'users')
            <div class="card-body m-5 mt-3">
                <div class="table" style="max-height: 360px; overflow-y: auto; overflow-x: auto;">
                    <table class="table-striped-columns text-center"
                        style="width: 100%; min-width: 1250px; max-height: 2100px; ">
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
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($proses as $item)
                                    <tr>
                                        <td class="">{{ $loop->iteration }}</td>
                                        <td class="col-xs-4">{{ ucfirst($item->models ? $item->models->nama : '') }}</td>
                                        <td class="col-xs-5">{{ ucfirst($item->part ? $item->part->no_part : '') }}</td>
                                          <td class="col-xs-5">{{ ucfirst($item->part ? $item->part->namapart : '') }}</td>
                                        <td class="col-xs-5">{{ ucfirst($item->subpart ? $item->subpart->nomor : '') }}
                                        </td>
                                        <td class="col-xs-5">{{ ucfirst($item->subpart ? $item->subpart->nama : '') }}</td>
                                        <td class="col-xs-1">{{ $item->mesin }}</td>
                                        <td class="col-xs-1">{{ $item->nopros }}</td>
                                        <td class="col-md-1">{{ $item->proses }}</td>   
                                    </tr>
                                @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
            @include('sweetalert::alert')
        </div>

        @stack('js')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-single').select2();
            });
        </script>
    @endsection
