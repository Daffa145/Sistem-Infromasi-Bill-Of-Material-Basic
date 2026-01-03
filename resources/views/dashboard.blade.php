@extends('layouts.main')

@section('container')
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 ms-4 me-4 border-bottom">
        <h1 class="h2">Dashboard</h1>
    </div>
    
        <div class="container mt-4">
            <div class="row">
                <!-- Kotak Kurikulum -->
                <div class="col-sm-3 mb-4">
                    <div class="card text-center bg-white border-primary">
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalCustomers }}</h5>
                            <p class="card-text">Customer</p>
                        </div>
                        <a href="custdashboard/customer" class="btn btn-outline-primary">View Details <i
                                class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                </div>

                <!-- Kotak Jurusan -->
                <div class="col-sm-3 mb-4">
                    <div class="card text-center bg-white border-danger">
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalModel }}</h5>
                            <p class="card-text">Type <span class="fst-italic">(Model)</span></p>
                        </div>
                        <a href="model/model" class="btn btn-outline-danger">View Details <i
                                class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                </div>

                <!-- Kotak Mata Kuliah -->
                <div class="col-sm-3 mb-4">
                    <div class="card text-center bg-white border-warning">
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalPart }}</h5>
                            <p class="card-text">Part</p>
                        </div>
                        <a href="part/part-board" class="btn btn-outline-warning">View Details <i
                                class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                </div>
                <div class="col-sm-3 mb-4">
                    <div class="card text-center bg-white border-warning">
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalSubpart }}</h5>
                            <p class="card-text">Subpart</p>
                        </div>
                        <a href="subpart/subpart-board" class="btn btn-outline-warning">View Details <i
                                class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                </div>
                <div class="col-sm-3 mb-4">
                    <div class="card text-center bg-white border-warning">
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalBom }}</h5>
                            <p class="card-text">BOM</p>
                        </div>
                        <a href="bom/bom-board" class="btn btn-outline-warning">View Details <i
                                class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                </div>
                <div class="col-sm-3 mb-4">
                    <div class="card text-center bg-white border-warning">
                        <div class="card-body">
                            <h5 class="card-title">{{ $totalProses }}</h5>
                            <p class="card-text">Proses</p>
                        </div>
                        <a href="proses/board" class="btn btn-outline-warning">View Details <i
                                class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                </div>
            </div>
        </div>
    
    @endsection
