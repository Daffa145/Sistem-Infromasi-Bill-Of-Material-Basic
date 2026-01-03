@extends('layouts.main')

@section('container')
    <!-- Isi Formulir: Rincian Bagian -->
    <div class="d-flex justify-content-center pb-4">
        <div class="card col-14 col-md-10 mt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-2 ms-4 me-4 border-bottom">
            <div class="d-flex align-items-center">
                <a href="/part/part-board" class="btn btn-outline-danger position-absolute top-0 end-0 m-3">
                    <i class="bi bi-x"></i>
                </a>
            </div>
            <div class="card-body mt-5" style="font-size: 12px;">
                <table class="table table-bordered text-center">
                    <thead>

                        <tr>
                            <th>MODEL</th>
                            <th>PICTURE (ASSY)</th>
                            <th>NO. ASSY</th>
                            <th>NAMA ASSY (RKPS)</th>
                        </tr>

                    </thead>
                    <tbody>
                        <tr>
                            </td>
                            <td class="col-md-1">
                                <span class="fw-semibold">
                                    {{ $dtPart->models->nama }}
                                </span>
                            </td>
                            <td class="col-md-3">
                                @if ($dtPart->gambar_part1)
                                    <img src="{{ asset('public/' . $dtPart->gambar_part1) }}" width="85" height="85"
                                        class="mt-2">
                                @endif
                            </td>
                            <td class="col-md-2">
                                <span class="fw-semibold">
                                    {{ $dtPart->no_part }}
                                </span>
                            </td>
                            <td class="col-md-4">
                                <span class="fw-semibold">
                                    {{ $dtPart->namapart }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="card-body text-center table-responsive"
                    style="overflow-x: auto; overflow-y: auto;  height: 17rem;">

                    <table class="table table-bordered text-center">
                        <thead style="position: sticky; top: 1; z-index: 1; ">
                            <tr>
                                <th>PICTURE (SUB PART)</th>
                                <th>NO. SUB PART</th>
                                <th>NAMA SUB PART</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subpart as $index => $sp)
                                <tr>
                                    <!-- Kolom gambar -->
                                    <td>
                                        @if ($sp->image)
                                            <img src="{{ asset('public/' . $sp->image) }}" width="75" height="75"
                                                class="mb-1">
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>
                                    <!-- Kolom nomor subpart -->
                                    <td>
                                        {{ $sp->nomor ?? '-' }}
                                    </td>

                                    <!-- Kolom nama subpart -->
                                    <td>
                                        {{ $sp->nama ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endsection
