@extends('layouts.main')

@section('container')
    <div class="card mt-4 ms-3 " style="width: 65rem; height: 35rem; ">
    <div class="d-flex flex-wrap flex-md-nowrap mt-3 ms-3 ">
        <div class="d-inline-block">
            <div class="dropdown">
                <a class="btn btn-primary text-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    {{ ucfirst($dtPart->customers ? $dtPart->customers->id_customer : '') }}
                </a>


                <ul class="dropdown-menu w-100">
                    @foreach ($dtPart->pluck('customer_id')->unique() as $customerId)
                        @php
                            $customer = $dtPart->firstWhere('customer_id', $customerId)->customers;
                        @endphp
                        <a class="dropdown-item"
                            href="/part-board2/{{ $customerId }}">{{ ucfirst($customer->id_customer ?? 'Unknown Customer') }}</a>
                    @endforeach
                </ul>


            </div>
        </div>
                
        <div class="d-inline-block">

            <div class="dropdown ms-1">
                <a class="btn btn-primary text-light btn-sm " type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    {{ ucfirst($dtPart->models->nama ?? '') }}
                </a>
            </div>

        </div>

    </div>
        <div class="card-body text-centertable-responsive mt-1"
            style=" overflow-x: auto; overflow-y: auto; overflow-y: auto; font-size:12.5px;">


            <table id="search-results" class="table-striped table-bordered table-sm m-1 text-center"
                style="width: 100%; min-width: 300px; min-height: 700px;">
                <thead class="thead-light mb-5">

                    <tr>
                        <th class="col-xs-1">Gambar</th>
                        <th class="col-xs-1">No Part</th>
                        <th class="col-xs-1">Nama Part</th>
                        <th class="col-xs-1">SubPart</th>
                    
                    </tr>
                </thead>
                <tbody id="search-results-body table-hover">

                    <tr>
                        <td class="col-">
                            @if ($dtPart->gambar_part1)
                                <img src="{{ asset('public/' . $dtPart->gambar_part1) }}" width="100" height="100">
                            @endif

                        </td>

                        <td class="col-">{{ $dtPart->no_part }}</td>
                        <td class="col-">{{ $dtPart->namapart }}</td>

                        <td class="col-">
                            @foreach ($dtPart->subpart as $subpart)
                                @if ($subpart->image)
                                    <img src="{{ asset('/public/image/' . $subpart->image) }}" width="100" height="100"
                                        alt="Image">
                                @endif
                            @endforeach

                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                    <tr>
                        <th class="col-xs-3">Vol/Mth</th>
                        <th class="col-xs-3">Process</th>
                        <th class="col-xs-3">Supplier</th>
                        <th class="col-xs-3">Kode</th>
                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->vol_mth }}</td>
                        <td class="col-">
                            {!! nl2br(e($dtPart->process)) !!}
                        </td>
                        {{-- <td class="col-">{{ $dtPart->supplier }}</td> --}}
                        <td class="col-">
                            <ul style="list-style: none;">
                                @foreach ($dtPart->subpart as $subpart)
                                    @if ($subpart->image)
                                        <li>{{ $subpart->image }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </td>
                        {{-- {{ ucfirst($dtPart->supplier ? $dtPart->supplier->id_supplier : 'no customer found') }}</td> --}}
                        <td class="col-">{{ $dtPart->kode }}</td>
                    </tr>
                    <tr>
                        <th class="col-xs-3">Gop(sub)</th>
                        <th class="col-xs-3">GOP(assy)</th>
                        <th class="col-xs-2">Qty Part Item</th>
                        <th class="col-xs-2">Qty Dies</th>
                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->sub }}</td>
                        <td class="col-">{{ $dtPart->assy }}</td>
                        <td class="col-">{{ $dtPart->qty_pitem }}</td>
                        <td class="col-">{{ $dtPart->qty_dies }}</td>
                    </tr>

                    <tr>
                        <th class="col-xs-3">Tonage</th>
                        <th class="col-xs-3">Press M/C Tonase</th>
                        <th class="col-xs-3">Dies Panjang</th>
                        <th class="col-xs-3">Dies Lebar</th>
                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->tonage }}</td>
                        <td class="col-">{{ $dtPart->press_mc_tonase }}</td>
                        <td class="col-">{{ $dtPart->dies_panjang }}</td>
                        <td class="col-">{{ $dtPart->dies_lebar }}</td>
                    </tr>
                    <tr>
                        <th class="col-xs-1">Dies Tinggi</th>
                        <th class="col-xs-1">Weld Spot</th>
                        <th class="col-xs-1">Weld.CO2 M/C</th>
                        <th class="col-xs-1">Jig Spot Weld</th>
                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->dies_tinggi }}</td>
                        <td class="col-">{{ $dtPart->weldspot }}</td>
                        <td class="col-">{{ $dtPart->weldco }}</td>
                        <td class="col-">{{ $dtPart->jigspot_weld }}</td>
                    </tr>
                    <tr>
                        <th class="col-xs-1">Jig Weld/Assy</th>
                        <th class="col-xs-1">Insp.Jig</th>
                        <th class="col-xs-1">CF</th>
                        <th class="col-xs-4">Cycle Time</th>
                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->jigweld_assy }}</td>
                        <td class="col-">{{ $dtPart->insp_jig }}</td>
                        <td class="col-">{{ $dtPart->cf }}</td>
                        <td class="col-">{{ $dtPart->cycle_time }}</td>
                    </tr>
                    <tr>
                        <th class="col-xs-4">Tinggi mm</th>
                        <th class="col-xs-4">Width mm</th>
                        <th class="col-xs-4">length mm</th>
                        <th class="col-xs-4">Pitch</th>
                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->t_mm }}</td>
                        <td class="col-">{{ $dtPart->width_mm }}</td>
                        <td class="col-">{{ $dtPart->length_mm }}</td>
                        <td class="col-">{{ $dtPart->pitch }}</td>

                    </tr>
                    <tr>
                        <th class="col-xs-4">Strip/Coil</th>
                        <th class="col-xs-4">Konsumsi</th>
                        <th class="col-xs-3">Berat Part</th>
                        <th class="col-xs-3">Berat Scap</th>
                        {{-- <th class="col-xs-3">Remarks</th> --}}

                    </tr>
                    <tr>
                        <td class="col-">{{ $dtPart->strip_coil }}</td>
                        <td class="col-">{{ $dtPart->konsumsi }}</td>
                        <td class="col-">{{ $dtPart->berat_part }}</td>
                        <td class="col-">{{ $dtPart->berat_scap }}</td>
                        {{-- <td class="col-">{{ $part->remarks }}</td> --}}

                    </tr>

            </table>
            </td>
            </tr>
            </tbody>
            </table>
        </div>




        {{-- <div class="d-flex justify-content-center mt-2">
            {{-- {{ $dtPart->links() }} 

            @if (auth()->user()->role == 'admin')
                <a href="/part-edit/{{ $dtPart->id }}" class="btn btn-warning btn-sm ms-3 mt-1" style="height:32px;">
                    <i class="bi bi-pencil-square"></i>
                </a>



                <form action="{{ route('part-board.delete', $dtPart->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm ms-2 mt-1"><i class="bi bi-trash3"></i></button>
                </form>
            @endif
            </td>
        </div> --}}
    </div>
    </div>

    @include('sweetalert::alert')
@endsection
