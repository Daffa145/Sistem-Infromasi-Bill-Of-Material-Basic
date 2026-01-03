@extends('layouts.main')

@section('container')
    <div class="d-flex mt-2 justify-content-center align-items-center ">
        <div class="card col-18 col-md-12">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-3 me-3 border-bottom">
                <h1 class="h3">BOM-(Bill of Material)</h1>
            </div>

            <div class="d-flex align-items-center">
                @if (auth()->user()->role == 'admin')
                    <a class="btn btn btn-outline-success btn-sm ms-5" href="/bom/bom-tambah" role="button"><i
                            class="bi bi-clipboard2-plus-fill"></i> Tambah</a>
                @endif
                <div class="container-fluid col-6 col-md-4 mb-1 me-5 mt-2">
                    <form class="d-flex" action="/bom/bom-board" method="get" role="search">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search"
                            aria-label="Search">
                        <button class="btn btn-outline-success" type="submit">search</button>
                        <a href="/bom/bom-board" class="btn btn-outline-danger ms-2"><i class="bi bi-x"></i></a>
                    </form>
                </div>
            </div>
            <div class="card-body text-centertable-responsive mt-3"
                style="overflow-x: auto; overflow-y: auto; font-size:12.5px; max-height: 400px;">
                <table class="table mt-3">
                    <thead class="fs-6 text-center">
                        <tr>
                            <th scope="col-md-4">No.</th>
                            <th scope="col-md-4">Model</th>
                            <th scope="col-md-4">Picture (ASSY)</th>
                            <th scope="col-md-4">Part No</th>
                            <th scope="col-md-4">Part Name</th>
                            <th scope="col-md-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bom->unique('part_id')->values() as $index => $item)

                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->part->models->nama ?? '-' }}</td>
                                <td>
                                    @if ($item->part->gambar_part1)
                                        <img src="{{ asset('public/' . $item->part->gambar_part1) }}" width="85" height="85" class="mt-2">
                                    @endif
                                </td>
                                <td>{{ $item->part->no_part ?? '-' }}</td>
                                <td>{{ $item->part->namapart ?? '-' }}</td>
                                <td class="col-xxl-1 d-flex justify-content-start gap-2 mt-2 pb-5">
                                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $item->id }}">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                    </button>
                    
                                    @if (auth()->user()->role == 'admin')
                                        {{-- <a href="/bom-edit/{{ $item->id }}" class="btn btn-outline-warning"><i class="bi bi-pencil-fill"></i></a> --}}
                                        <form action="{{ route('bom-board.delete', $item->id) }}" method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash3-fill"></i></button>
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
    </div>

    @foreach($bom as $index => $item)   
    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">Detail BOM</h5>
                    
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body card-body">
                    
                    <button onclick="printModalContent(this)" class="btn btn-outline-primary btn-sm ms-3 no-print">
                        <i class="bi bi-printer"></i> Print Detail
                    </button>
                    
                <div class="modal-body card-body printable-area">
                    <p class="mb-1"><span class="fw-semibold">Customer:</span> {{ $item->part->models->customers->nama ?? '-' }}</p>
                    <p class="mb-1"><span class="fw-semibold">Model:</span> {{ $item->part->models->nama ?? '-' }}</p>
                    <p class="mb-2"><span class="fw-semibold">No. Dokumen:</span> {{ $item->part->models->no_dokumen ?? '-' }}</p>
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>PICTURE (ASSY)</th>
                                <th>NO. ASSY</th>
                                <th>NAMA ASSY (RKPS)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="col-md-3">
                                    @if ($item->part->gambar_part1)
                                        <img src="{{ asset('public/' . $item->part->gambar_part1) }}" width="85" height="85" class="mt-2">
                                    @endif
                                </td>
                                <td class="col-md-2">
                                    <span class="fw-semibold">{{ $item->part->no_part ?? '-' }}</span>
                                </td>
                                <td class="col-md-4">
                                    <span class="fw-semibold">{{ $item->part->namapart ?? '-' }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
    
                    {{-- Tabel subpart terkait --}}
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-bordered text-center">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>PICTURE (SUB PART)</th>
                                    <th>NO. SUB PART</th>
                                    <th>NAMA SUB PART</th>
                                    <th>QTY</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item->part->subpart as $sub)
                                <tr>
                                    <td>
                                        @if ($sub->image)
                                            <img src="{{ asset('public/' . $sub->image) }}" width="85" height="85" class="mt-2">
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>
                                    <td>{{ $sub->nomor ?? '-' }}</td>
                                    <td>{{ $sub->nama ?? '-' }}</td>
                                    <td>{{ $item->qty_sub ?? '-' }}</td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    @endforeach
    


<style>
    p, td, th{
        font-size: 14px;
        font-family: 'poppins'
    }
    
</style>
<style>
    @media print {
        body * {
            visibility: hidden;
        }

        .printable-area, .printable-area * {
            visibility: visible;
        }

        .printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .btn, .modal-backdrop, .modal-header, .modal-footer {
            display: none !important;
        }
    }
</style>

<script>
    function printModalContent(button) {
        // Ambil elemen konten yang akan dicetak
        const printable = button.closest('.modal-body').querySelector('.printable-area');

        // Ambil isi HTML dari elemen tersebut
        const printContents = printable.innerHTML;

        // Simpan isi body asli
        const originalContents = document.body.innerHTML;

        // Ganti body dengan konten yang ingin dicetak
        document.body.innerHTML = printContents;

        // Panggil print
        window.print();

        // Kembalikan isi body asli setelah print
        document.body.innerHTML = originalContents;

        // Reload agar halaman kembali seperti semula (opsional tapi aman)
        location.reload();
    }
</script>


@endsection