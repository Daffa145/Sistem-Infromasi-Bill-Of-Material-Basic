@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-16 col-md-12 mt-4 ">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Edit Model</h1>
            </div>

            <form action="{{ route('update', $dtModels->id) }}" method="post" class="row g-3 m-4 mb-5 justify-content-center">
                @csrf
                @method('PUT')
                <div class="col-8">
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama "
                        value="{{ ucfirst($dtModels->customers ? $dtModels->customers->nama : 'no customer found') }}"
                        readonly>
                </div>
                <div class="col-8">
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Model"
                        value="{{ $dtModels->nama }}">
                </div>
                <div class="col-8">
                    <input type="text" id="nodokumen" name="no_dokumen" class="form-control" placeholder="No Dokumen"
                        value="{{ $dtModels->no_dokumen }}" required>
                </div>
                <div class="col-8 mb-3">
                    <button type="submit" class="btn btn-outline-success">Simpan</button>
                </div>
        </div>
    </div>

    <br>    
    <script>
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
    </div>
@endsection
