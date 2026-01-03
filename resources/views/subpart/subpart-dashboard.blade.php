@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-14 col-md-12 mt-4 ">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
                <h1 class="h3">Data Subpart</h1>
            </div>

            <div class="d-flex mt-3 ms-4 justify-content-between flex-wrap flex-md-nowrap" style="width: 50%;">
                <div class="input-group  me-2 mb-2" style="flex: 1;">
                    <select id="customer_id" name="customer_id" class="form-control js-example-basic-single" required>
                        <option value="">Pilih Customer</option>
                        @foreach ($customers as $item)
                            <option class="fw-semibold" value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group  me-2 mb-2" style="flex: 1;">
                    <select id="models_id" name="models_id" class="form-control js-example-basic-single fw-semibold"
                        required>
                        <option value="" class="fw-semibold">Pilih Type (Model)</option>
                    </select>
                </div>

                <div class="input-group  me-2 mb-2" style="flex: 1;">
                    <select id="part_id" name="part_id" class="form-control js-example-basic-single" required>
                        <option value="" class="fw-semibold">Pilih Part</option>
                    </select>
                </div>

                <div class="ms-3" style="margin-right:-85%; padding-left:80%">
                    <a class="btn btn-outline-success btn-sm shadow-sm" href="/subpart/subpart-tambah" role="button"><i
                            class="bi bi-clipboard2-plus-fill"></i></a>
                    <a href="/subpart/subpart-board" class="btn btn-outline-danger ms-2"><i class="bi bi-x-square"></i></a>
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
                            {{-- <th scope="col-md-4">MESIN</th>
                            <th scope="col-md-4">NOPROS</th>
                            <th scope="col-md-4">PROSES</th> --}}
                            <th scope="col-md-4">opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subpart as $item)
                            <tr class="text-center">
                                <th class="col-1">{{ $loop->iteration }}</th> <!-- Perbaikan di sini -->
                                <td class="">
                                    @if ($item->image)
                                        <img src="{{ asset('public/' . $item->image) }}" width="80" height="80">
                                    @endif
                                </td>
                                <td>{{ $item->nomor }}</td>
                                <td>{{ $item->nama }}</td>
                                {{-- <td>{{ $item->mesin }}</td>
                                <td>{{ $item->nopros }}</td>
                                <td> {!! nl2br(e($item->process)) !!}</td> --}}
                                <td class="col-xxl-1 d-flex justify-content-start gap-2 mt-2 pb-5">
                                    @if (auth()->user()->role == 'admin')
                                        <a href="/subpart-edit/{{ $item->id }}" class="btn btn-outline-warning"><i
                                                class="bi bi-pencil-fill"></i></a>
                                        <form action="{{ route('subpart-dashboard.delete', $item->id) }}" method="post"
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
        @stack('js')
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
                                $('#models_id').empty().append(
                                    '<option value="">Pilih Type (Model)</option>');
                                $.each(data, function(key, value) {
                                    $('#models_id').append('<option value="' + value.id +
                                        '">' + value.nama + '</option>');
                                });
                            }
                        });
                    } else {
                        $('#models_id').empty().append('<option value="">Pilih Type (Model)</option>');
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
                                $('#part_id').empty().append(
                                '<option value="">Pilih Part</option>');
                                $.each(data, function(key, value) {
                                    $('#part_id').append('<option value="' + value.id +
                                        '">' + value.namapart + '</option>');
                                });
                            }
                        });
                    } else {
                        $('#part_id').empty().append('<option value="">Pilih Part</option>');
                    }
                });

                // Ketika part dipilih, arahkan ke halaman subpart-dashboard
                $('#part_id').on('change', function() {
                    var part_id = $(this).val();
                    if (part_id) {
                        window.location.href = '/subpart-dashboard/' + part_id;
                    }
                });
            });
        </script>
        @include('sweetalert::alert')
    @endsection
