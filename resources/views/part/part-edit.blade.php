@extends('layouts.main')

@section('container')
    <div class="d-flex justify-content-center pb-4">
        <div class="card col-16 col-md-12 mt-4">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 ms-4 me-4 border-bottom">
                <h1 class="h3">Edit Part</h1>
            </div>

            <div class="card-body text-centertable-responsive"
                style=" overflow-x: auto; overflow-y: auto; overflow-y: auto; font-size:12.5px;">
                <form action="{{ route('part-detail.update', $editPart->id) }}" method="post"
                    class="row g-1 m-4 justify-content-center" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Gambar Part</span>
                        <input type="file" id="gambar_part1" name="gambar_part1" class="form-control">
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Part No</span>
                        <input type="text" id="no_part" name="no_part" class="form-control" placeholder="Nomor Part"
                            value="{{ $editPart->no_part }}">
                    </div>
                    <div class="input-group mb-3 col-md-3">
                        <span class="input-group-text">Part Name</span>
                        <input type="text" id="namapart" name="namapart" class="form-control" placeholder="Nama Part"
                            value="{{ $editPart->namapart }}">
                    </div>
                    <div class="col-2 mb-3">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
            </div>

            </form>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
@endsection


{{-- 
<div>    
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Vol Mth</span>
       <input type="text" id="vol_mth" name="vol_mth" class="form-control" placeholder="vol_mth"
           value="{{ $editPart->vol_mth }}">
   </div>
   
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Kode</span>
       <input type="text" id="kode" name="kode" class="form-control" placeholder="kode"
           value="{{ $editPart->kode }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Sub</span>
       <input type="text" id="sub" name="sub" class="form-control" placeholder="GOP(sub)"
           value="{{ $editPart->sub }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Assy</span>
       <input type="text" id="assy" name="assy" class="form-control" placeholder="GOP(assy)"
           value="{{ $editPart->assy }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Qty Part Item</span>
       <input type="text" id="qty_pitem" name="qty_pitem" class="form-control" placeholder="Qty Part Item"
           value="{{ $editPart->qty_pitem }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Qty Dies</span>
       <input type="text" id="qty_dies" name="qty_dies" class="form-control" placeholder="Qty Dies"
           value="{{ $editPart->qty_dies }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Tonage</span>
       <input type="text" id="tonage" name="tonage" class="form-control" placeholder="Tonage"
           value="{{ $editPart->tonage }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Press mc Tonase</span>
       <input type="text" id="press_mc_tonase" name="press_mc_tonase" class="form-control"
           placeholder="Press M/C Tonase" value="{{ $editPart->press_mc_tonase }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Dies Panjang</span>
       <input type="text" id="dies_panjang" name="dies_panjang" class="form-control"
           placeholder="Dies Panjang" value="{{ $editPart->dies_panjang }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Dies Lebar</span>
       <input type="text" id="dies_lebar" name="dies_lebar" class="form-control"
           placeholder="Dies Lebar" value="{{ $editPart->dies_lebar }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Dies Tinggi</span>
       <input type="text" id="dies_tinggi" name="dies_tinggi" class="form-control"
           placeholder="Dies Tinggi" value="{{ $editPart->dies_tinggi }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Weld Spot</span>
       <input type="text" id="weldspot" name="weldspot" class="form-control"
           placeholder="Weld.Spot M/C" value="{{ $editPart->weldspot }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Weld Co</span>
       <input type="text" id="weldco" name="weldco" class="form-control" placeholder="Weld.CO2 M/C"
           value="{{ $editPart->weldco }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Jig Spot Weld</span>
       <input type="text" id="jigspot_weld" name="jigspot_weld" class="form-control"
           placeholder="Jig Spot Weld" value="{{ $editPart->jigspot_weld }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Jig Weld Assy</span>
       <input type="text" id="jigweld_assy" name="jigweld_assy" class="form-control"
           placeholder="Jig Weld/Assy" value="{{ $editPart->jigweld_assy }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Insp Jig</span>
       <input type="text" id="insp_jig" name="insp_jig" class="form-control" placeholder="Insp.Jig"
           value="{{ $editPart->insp_jig }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">CF</span>
       <input type="text" id="cf" name="cf" class="form-control" placeholder="cf"
           value="{{ $editPart->cf }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Cycle Time</span>
       <input type="text" id="cycle_time" name="cycle_time" class="form-control"
           placeholder="cycle_time" value="{{ $editPart->cycle_time }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">T mm</span>
       <input type="text" id="t_mm" name="t_mm" class="form-control" placeholder="t_mm"
           value="{{ $editPart->t_mm }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Width mm</span>
       <input type="text" id="width_mm" name="width_mm" class="form-control" placeholder="Width mm"
           value="{{ $editPart->width_mm }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Length mm</span>
       <input type="text" id="length_mm" name="length_mm" class="form-control" placeholder="Length mm"
           value="{{ $editPart->length_mm }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Pitch</span>
       <input type="text" id="pitch" name="pitch" class="form-control" placeholder="Pitch"
           value="{{ $editPart->pitch }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Strip Coil</span>
       <input type="text" id="strip_coil" name="strip_coil" class="form-control"
           placeholder="Strip/Coil" value="{{ $editPart->strip_coil }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Konsumsi</span>
       <input type="text" id="konsumsi" name="konsumsi" class="form-control" placeholder="Konsumsi"
           value="{{ $editPart->konsumsi }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Berat Part</span>
       <input type="text" id="berat_part" name="berat_part" class="form-control"
           placeholder="berat_part" value="{{ $editPart->berat_part }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Berat Scap</span>
       <input type="text" id="berat_scap" name="berat_scap" class="form-control"
           placeholder="berat_scap" value="{{ $editPart->berat_scap }}">
   </div>
   <div class="input-group mb-3 col-md-3">
       <span class="input-group-text">Remarks</span>
       <input type="text" id="remarks" name="remarks" class="form-control" placeholder="Remarks"
           value="{{ $editPart->remarks }}">
   </div>
</div> --}}
