@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center">
        <div class="card col-14 col-md-10 mt-4">


            <div class="card-body text-centertable-responsive"
                style=" overflow-x: auto; overflow-y: auto; overflow-y: auto; font-size:12.5px;">

                @if (auth()->user()->role == 'admin')
                    {{-- <div class="input-group mb-2 col-md-1" style="width: 15%;">
                <select id="customer_id" name="customer_id" class="form-control js-example-basic-single fw-semibold"
                    style="width: 50%;" required>
                    @foreach ($dtPart->unique('customer_id') as $item)
                    <option value="">{{ ucfirst($item->customers ? $item->customers->id_customer : '') }}</option>
                    @endforeach
                </select>
            </div>

            <div class="input-group mb-1 col-md-1" style="width: 15%;">
                <select id="modelsID" name="models_id" class="form-control js-example-basic-single fw-semibold"
                    style="width: 50%;" required>
                    @foreach ($dtPart->unique('models_id') as $item)
                    <option value="">{{ ucfirst($item->models ? $item->models->nama : '') }}</option>
                    @endforeach
                </select>
            </div> --}}


                    <div class="col-md-3 card text-start bg-white border-success">
                        <div class="d-flex ms-2 mt-2">
                            @foreach ($dtPart->unique('customer_id') as $item)
                                <span class="fw-medium">Customer </span> <span class=" fw-medium ps-3">:</span> <span
                                    class="ps-1">{{ ucfirst($item->customers ? $item->customers->id_customer : '') }}</span>
                            @endforeach
                        </div>
                        <div class="d-flex ms-2">
                            @foreach ($dtPart->unique('models_id') as $item)
                                <span class="fw-medium">Type</span> <span class=" fw-medium ps-5">:</span> <span
                                    class="ps-1">{{ ucfirst($item->models ? $item->models->nama : '') }}</span>
                            @endforeach
                        </div>
                        <div class="d-flex ms-2 mb-2">
                            @foreach ($dtPart->unique('models_id') as $item)
                                <span class="fw-medium">Dokumen </span> <span class=" fw-medium ps-3">:</span> <span
                                    class="ps-1">{{ ucfirst($item->models ? $item->models->no_dokumen : '') }}</span>
                            @endforeach
                        </div>
                    </div>
                    <a href="/part/part-board" class="btn btn-outline-danger position-absolute top-0 end-0 m-3">
                        <i class="bi bi-x"></i>
                    </a>
                @endif
                <div class="card-body text-centertable-responsive mt-3"
                    style="overflow-x: auto; overflow-y: auto; font-size:12.5px; max-height: 400px;">
                    <table class="table mt-3">
                        <thead class="fs-6 text-center">
                            <tr>
                                <th scope="col-md-4">No.</th>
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
                                    <td>
                                        @if ($item->gambar_part1)
                                            <img src="{{ asset('public/' . $item->gambar_part1) }}" width="80"
                                                height="80">
                                        @endif
                                    </td>
                                    <td>{{ $item->no_part }}</td>
                                    <td>{{ $item->namapart }}</td>
                                    <td class="col-xxl-1 d-flex justify-content-start gap-2 mt-2 pb-5">
                                        <a href="/part-detail2/{{ $item->id }}" class=" btn btn-outline-success"><i
                                                class="bi bi-box-arrow-in-right"></i></a>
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
    </div>

    @stack('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });


        $(document).ready(function() {
            $('.js-example-basic-single').select2();

            // Ketika customer dipilih
            $('#customer_id').on('change', function() {
                var customer_id = $(this).val();
                if (customer_id) {
                    $.ajax({
                        url: '/get-models/' +
                        customer_id, // Ganti sesuai rute untuk mengambil model berdasarkan customer
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#modelsID').empty().append(
                                '<option value="">Pilih Type (Model)</option>');
                            $.each(data, function(key, value) {
                                $('#modelsID').append(
                                    '<option value="' + value.id + '">' + value
                                    .nama + '</option>');
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                        }
                    });
                } else {
                    $('#modelsID').empty().append('<option value="">Pilih Type (Model)</option>');
                }
            });

            // Ketika model dipilih, redirect ke halaman part
            $('#modelsID').on('change', function() {
                var models_id = $(this).val();
                if (models_id) {
                    window.location.href = '/part-detail/' + models_id; // Ganti dengan rute halaman part
                }
            });
        });


        <script >
        @endsection
