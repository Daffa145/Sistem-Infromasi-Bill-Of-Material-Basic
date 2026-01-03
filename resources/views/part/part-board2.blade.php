@extends('layouts.main')

@section('container')
<div class="d-flex justify-content-center">
    <div class="card col-14 col-md-10 mt-4">
        <div class="card-body text-centertable-responsive justify-content-center"
            style=" overflow-x: auto; overflow-y: auto; overflow-y: auto; font-size:12.5px;">

            <div class="d-inline-block">
                <div class="">
                    @foreach ($dtPart->unique('customer_id') as $item)
                        <a class="btn btn-primary text-light btn-sm " type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            {{ ucfirst($item->customers ? $item->customers->id_customer : '') }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="d-inline-block">
                <div class="dropdown ms-1">
                    <a class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Models
                    </a>
                    <ul class="dropdown-menu w-50">
                        @foreach ($dtPart->unique('models_id') as $item)
                            <a class="dropdown-item"
                                href="/part-detail/{{ $item->models_id }}">{{ ucfirst($item->models->nama ?? '') }}</a>
                        @endforeach
                    </ul>
                </div>
            </div>

            
     
           <table class="table mt-3">
               <thead class="fs-6 text-center">
                   <tr>
                       <th scope="col-md-4">No.</th>
                       <th scope="col-md-4">Gambar</th>
                       <th scope="col-md-4">Part No</th>
                       <th scope="col-md-4">Part Name</th>
                       <th scope="col-md-4"></th>
                   </tr>
               </thead>
               
           </table>

</div>
</div>
@endsection 



            
