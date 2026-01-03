@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-18 col-md-12 mt-4 ">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Tambah Model</h1>
            </div>

            <form action="{{ route('tambah-models') }}" method="post" class="row g-3 m-4 mb-5 justify-content-center">
                @csrf
                <div class="input-group" style="width: 66.5%;">
                    <select id="customer_id" name="customer_id" class="form-control js-example-basic-single"required>
                        <option value="">Pilih Customer</option>
                        @foreach ($customers as $item)
                            <option class="fw-semibold"value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-8">
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Model"
                        required>
                </div>
                <div class="col-8">
                    <input type="text" id="nodokumen" name="no_dokumen" class="form-control" placeholder="No Dokumen">
                </div>
                <div class="col-8 mb-3">
                    <button type="submit" class="btn btn-outline-success">Simpan</button>
                </div>
        </div>
    </div>

    <br>
    @stack('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });

        $(document).ready(function() {
            $('#customers-select').on('change', function() {
                var customers_id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/model/search',
                    data: {
                        customers_id: customers_id
                    },
                    success: function(data) {
                        $('#search-results').html(data);
                    }
                });
            });
        });
    </script>
@endsection
