@extends('layouts.main')

@section('container')

    <div class="d-flex mt-2 justify-content-center align-items-center ">
        <div class="card col-18 col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-3 me-3 border-bottom">
                <h1 class="h3">Data Part</h1>
            </div>

            <div class="d-flex align-items-center">
                @if (auth()->user()->role == 'admin')
                    <a class="btn btn btn-outline-success btn-sm ms-5" href="/part/part-tambah" role="button"><i class="bi bi-clipboard2-plus-fill"></i> Tambah</a>
                @endif
                <div class="container-fluid col-6 col-md-4 mb-1 me-5 mt-2">
                    <form class="d-flex" action="/part/part-board" method="get" role="search">
                      <input class="form-control me-2" type="search" name="search" placeholder="Search" aria-label="Search">
                      <button class="btn btn-outline-success" type="submit">search</button>
                      <a href="/part/part-board" class="btn btn-outline-danger ms-2"><i class="bi bi-x"></i></a>
                    </form>
                </div>
            </div>
            


            <div class="card-body text-centertable-responsive mt-1"
                    style="overflow-x: auto; overflow-y: auto; font-size:12.5px; max-height: 400px;">
                    <table class="table mt-1">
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
                            @foreach ($dtPart as $item)
                                <tr class="text-center">
                                    <th class="col-md-1">{{ $loop->iteration }}</th>
                                    <td>{{ ucfirst($item->models ? $item->models->nama : '') }}</td>
                                    <td>
                                        @if ($item->gambar_part1)
                                            <img src="{{ asset('public/' . $item->gambar_part1) }}" width="80"
                                                height="80">
                                        @endif
                                    </td>
                                    <td>{{ $item->no_part }}</td>
                                    <td>{{ $item->namapart }}</td>
                                    <td class="col-xxl-1 d-flex justify-content-start gap-2 mt-2 pb-5">
                                        {{-- <a href="/part-detail2/{{ $item->id }}" class=" btn btn-outline-success"><i
                                                class="bi bi-box-arrow-in-right"></i></a> --}}
                                        @if (auth()->user()->role == 'admin')
                                            <a href="/part-edit/{{ $item->id }}" class="btn btn-outline-warning"><i
                                                    class="bi bi-pencil-fill"></i></a>
                                            <form action="{{ route('part-detail.delete', $item->id) }}" method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger"><i
                                                        class="bi bi-trash3-fill"></i></button>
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
    {{-- @stack('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });




        $(document).ready(function() {

            // Ketika customer dipilih
            $('#customer_id').on('change', function() {
                var customer_id = $(this).val();
                if (customer_id) {
                    $.ajax({
                        url: '/get-models/' + customer_id,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#models_id').empty();
                            $('#models_id').append(
                                '<option value="">Pilih Type (Model)</option>');
                            $.each(data, function(key, value) {
                                $('#models_id').append('<option value="' + value.id +
                                    '">' + value.nama + '</option>');
                            });
                        }
                    });
                } else {
                    $('#models_id').empty();
                    $('#models_id').append('<option value="">Pilih Type (Model)</option>');
                }
            });

            // Ketika model dipilih
            $('#models_id').on('change', function() {
                var models_id = $(this).val();
                if (models_id) {
                    $.ajax({
                        url: '/get-parts/' + models_id,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#part_id').empty();
                            $('#part_id').append('<option value="">Pilih Part</option>');
                            $.each(data, function(key, value) {
                                $('#part_id').append('<option value="' + value.id +
                                    '">' + value.namapart + '</option>');
                            });
                        }
                    });
                } else {
                    $('#part_id').empty();
                    $('#part_id').append('<option value="">Pilih Part</option>');
                }
            });

            // Ketika part dipilih, bisa redirect ke halaman detail part
            $('#part_id').on('change', function() {
                var part_id = $(this).val();
                if (part_id) {
                    window.location.href = '/part-detail2/' + part_id;
                }
            });

        });
    </script> --}}
