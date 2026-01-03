@extends('layouts.main')

@section('container')
{{-- <div class="card mt-5 ms-3" style="width: 65rem; height: 33rem; "> --}}
<div class="card col-18 col-md-12 mt-2">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
        <h1 class="h3">Data Customer</h1>
    </div>

    <div class="d-flex align-items-center">
        @if(auth()->user()->role=="admin")
        <a class="btn btn btn-outline-success btn-sm ms-5" href="/custdashboard/tambahcust" role="button"><i
            class="bi bi-clipboard2-plus-fill"></i> Tambah</a>
        @endif
        <a class="btn btn-outline-primary btn-sm ms-2" onclick="printTable()" role="button">
            <i class="bi bi-printer"></i> Print
        </a>

        <div class="container-fluid col-6 col-md-4 mb-1 me-5 mt-2">
            <form class="d-flex" action="/custdashboard/customer" method="get" role="search">
              <input class="form-control me-2" type="search" name="search" placeholder="Search" aria-label="Search">
              {{-- <button class="btn btn-outline-success" type="submit">search</button>  --}}
              <a href="/custdashboard/customer" class="btn btn-outline-danger ms-2"><i class="bi bi-x"></i></a>
            </form>
        </div>
    </div>

    <div class="card-body m-5 mt-3">
        <div class="table-responsive" style="max-height: 350px; overflow-y: auto; overflow-x: auto;">
            <table class="table text-center"
                style="width: 110%; min-width: 2100px; max-height: 2100px; ">
                {{-- style="width: 100%; min-width: 2100px; max-height: 2100px; "> --}}
                <thead style="position: sticky; top: 0; background-color: white; z-index: 10;">
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Alamat 1</th>
                        <th scope="col">Alamat 2</th>
                        <th scope="col">Provinsi</th>
                        <th scope="col">Kontak</th>
                        <th scope="col">Telepon</th>
                        <th scope="col">Fax</th>
                        @if(auth()->user()->role=="admin")
                        <th scope="col">Aksi</th>
                        @endif  
                    </tr>
                </thead>
                <tbody> 
                    @foreach ($dtCustomer as $item)
                        <tr>
                            <td class="col-xxl-1">{{ $item->no_urut }}</td>
                            <td class="col-md-2">{{ ucfirst($item->nama) }}</td>
                            <td class="col-md-2">{{ ucfirst($item->alamat1) }}</td>
                            <td class="col-md-2">{{ ucfirst($item->alamat2) }}</td>
                            <td class="col-md-1">{{ ucfirst($item->provinsi) }}</td>
                            <td class="col-xl-1">{{ ucfirst($item->kontak) }}</td>
                            <td class="col-md-1">{{ ucfirst($item->telepon) }}</td>
                            <td class="col-md-1">{{ ucfirst($item->fax) }}</td>
                            
                            @if(auth()->user()->role=="admin")
                            <td class="col-md-3 d-flex justify-content-start gap-2 mt-1 pb-4 ">
                                <a href="/editcust/{{ $item->id }}" class="btn btn-outline-warning"><i class="bi bi-pencil-fill mb-1" style=" float: left;"></i></a>
                                <form action="{{ route('customer.delete', $item->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger"><i class=" bi bi-trash3-fill"></i></button>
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
    @push('scripts')
<script>
    function printTable() {
        // Ambil bagian yang ingin dicetak
        var printContents = document.querySelector('.card-body').innerHTML;

        // Buka window baru
        var printWindow = window.open('', '', 'height=800,width=1200');
        printWindow.document.write('<html><head><title>Print Data Customer</title>');

        // Sertakan style agar terlihat rapi saat dicetak
        printWindow.document.write(`
            <style>
                body {
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                th, td {
                    border: 1px solid #000;
                    padding: 6px;
                    text-align: center;
                }
                th {
                    background-color: #f2f2f2;
                }
            </style>
        `);

        printWindow.document.write('</head><body >');
        printWindow.document.write(printContents);
        printWindow.document.write('</body></html>');

        printWindow.document.close();
        printWindow.focus();

        // Jalankan print
        printWindow.print();
        printWindow.close();
    }
</script>
@endpush

@endsection