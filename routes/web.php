<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModelsController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\SubpartController;
use App\Http\Controllers\UserloginController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProsesController;
use App\Http\Controllers\BomController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/




Route::get('/', function () {
    return view('/login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'store']);



Route::group(['middleware' => ['auth', 'cekrole:admin']], function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('user/userlogin', [UserloginController::class, 'index']);

    Route::get('custdashboard/customer', [CustomersController::class, 'index'])->middleware('auth');
    Route::get('custdashboard/tambahcust', [CustomersController::class, 'create']);
    Route::post('/tambahcust', [CustomersController::class, 'store'])->name('tambahcust');
    Route::get('/editcust/{id}', [CustomersController::class, 'edit'])->name('editcust');
    Route::put('customer/update/{id}', [CustomersController::class, 'update'])->name('customer.update');
    Route::delete('/customer.delete/{id}', [CustomersController::class, 'destroy'])->name('customer.delete');


    


    Route::get('model/model', [ModelsController::class, 'index']);
    Route::get('model/tambah-models', [ModelsController::class, 'create']);
    Route::post('/tambah-models', [ModelsController::class, 'store'])->name('tambah-models');
    Route::get('/edit-model/{id}', [ModelsController::class, 'edit'])->name('edit-model');
    Route::post('/update/{id}', [ModelsController::class, 'update'])->name('update');
    Route::put('/update/{id}', 'ModelsController@update');
    Route::delete('/model.delete/{id}', [ModelsController::class, 'destroy'])->name('model.delete');


    Route::get('part/part-board', [PartController::class, 'index'])->name('part-board');
    Route::get('/part-board2/{id}', [PartController::class, 'partboard'])->name('part-board2');
    Route::get('/part-detail/{id}', [PartController::class, 'partdetail'])->name('part-detail');
    Route::get('/part-detail2/{id}', [PartController::class, 'partdetail2'])->name('part-detail2');
    Route::get('part/part-tambah', [PartController::class, 'create']);
    Route::post('/part-tambah', [PartController::class, 'store'])->name('part-tambah');
    Route::get('/part-edit/{id}', [PartController::class, 'edit'])->name('part-edit');
    // Route::post('/update/{id}', [PartController::class, 'update'])->name('update');
    Route::put('/part-detail/update/{id}', 'PartController@update')->name('part-detail.update');
    Route::delete('/part-detail.delete/{id}', [PartController::class, 'destroy'])->name('part-detail.delete');
    Route::get('part/image/{id}', [PartController::class, 'show'])->name('part.show');

    Route::get('/get-all-models', [PartController::class, 'getAllModels']);



    Route::get('subpart/subpart-board', [SubpartController::class, 'index'])->name('subpart-board');
    Route::get('subpart/subpart-tambah', [SubpartController::class, 'create']);
    Route::post('/subpart-tambah', [SubpartController::class, 'store'])->name('subpart-tambah');
    Route::put('/subpart-board/update/{subpart}', 'SubpartController@update')->name('subpart-board.update');
    Route::get('/subpart-edit/{subpart}', [SubpartController::class, 'edit'])->name('subpart-edit');
    Route::delete('/subpart.delete/{subpart}', [SubpartController::class, 'destroy'])->name('subpart.delete');
    // Route::delete('/customer.delete/{id}', [CustomersController::class, 'destroy'])->name('customer.delete');



    // Route::get('/subpart-dashboard/{id}', [SubpartController::class, 'subpartdashboard'])->name('subpart-dashboard');
    // Route::get('/getsubpart/{part_id}', [SubpartController::class, 'getsubpart']);
    // Route::put('/subpart-dashboard/update/{subpart}', 'SubpartController@update')->name('subpart-dashboard.update');
    // Route::get('/subpart-dashboard/{id}', [SubpartController::class, 'subpartdashboard'])->name('subpart-dashboard');
    //  Route::get('/subpart-dashboard/{subpart_id}', [SubpartController::class, 'dashboard'])->name('subpart-dashboard');



    Route::get('proses/board', [ProsesController::class, 'index']);
    Route::get('proses/tambah-proses', [ProsesController::class, 'create']);
    Route::post('/tambah-proses', [ProsesController::class, 'store'])->name('tambah-proses');
    Route::get('/edit-proses/{id}', [ProsesController::class, 'edit'])->name('edit-proses');
    Route::put('/detail-proses/update/{id}', [ProsesController::class, 'update'])->name('detail-proses.update');
    Route::delete('/proses.delete/{id}', [ProsesController::class, 'destroy'])->name('proses.delete');
    Route::get('/proses/pdf', [ProsesController::class, 'generatePDF'])->name('proses.pdf');


    Route::get('bom/bom-board', [BomController::class, 'index']);
    Route::get('bom/bom-tambah', [BomController::class, 'create']);
    Route::post('/bom-tambah', [BomController::class, 'store'])->name('bom.bom-tambah');

    Route::delete('/bom-board.delete/{id}', [BomController::class, 'destroy'])->name('bom-board.delete');
});

Route::group(['middleware' => ['auth', 'cekrole:admin,users']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/login',[LoginController::class, 'index'])->name('login');
    // Route::post('/login',[LoginController::class, 'authenticate']);
    // Route::post('/logout',[LoginController::class, 'logout']);

    Route::get('custdashboard/customer', [CustomersController::class, 'index']);


    Route::get('model/model', [ModelsController::class, 'index']);

    Route::get('part/part-board', [PartController::class, 'index'])->name('part-board');
    Route::get('/part-board2/{id}', [PartController::class, 'partboard'])->name('part-board2');
    Route::get('/part-detail/{id}', [PartController::class, 'partdetail'])->name('part-detail');
    Route::get('/part-detail2/{id}', [PartController::class, 'partdetail2'])->name('part-detail2');
    Route::get('part/image/{id}', [PartController::class, 'show'])->name('part.show');


    Route::get('/get-models/{customer_id}', [PartController::class, 'getModelsByCustomer']);
    Route::get('/get-part/{model_id}', [PartController::class, 'getPartsByModel']);


    Route::get('/get-models/{customer_id}', [PartController::class, 'getModels']);
    Route::get('/get-parts/{model_id}', [PartController::class, 'getParts']);


    Route::get('/detail-board/{subpart_id}', [ProsesController::class, 'showDetail']);
    Route::get('/proses/detail-board/{part_id}', [ProsesController::class, 'showDetailByPart'])->name('proses.detail-board');
    Route::get('/get-models/{customer_id}', [ProsesController::class, 'getModels']);
    Route::get('/get-parts/{models_id}', [ProsesController::class, 'getParts']);
    Route::get('/get-subparts/{part_id}', [ProsesController::class, 'getSubparts']);
    Route::get('/get-proses/{part_id}', [ProsesController::class, 'getProses'])->name('get.proses');

    Route::get('proses/board', [ProsesController::class, 'index']);
    Route::put('/detail-proses/update/{id}', [ProsesController::class, 'update'])->name('detail-proses.update');
    Route::get('/proses/pdf', [ProsesController::class, 'generatePDF'])->name('proses.pdf');


    Route::get('bom/bom-board', [BomController::class, 'index']);

});


// Route::get('supplier/supplierboard', [SupplierController::class, 'index']);
//     Route::get('supplier/tambah-supplier', [SupplierController::class, 'create']);
//     Route::post('/tambah-supplier', [SupplierController::class, 'store'])->name('tambah-supplier');
//     Route::get('/edit-supplier/{id}', [SupplierController::class, 'edit'])->name('edit-supplier');
//     Route::put('/supplier/update/{id}', 'SupplierController@update')->name('supplierboard.update');
//     Route::delete('/supplierboard.delete/{id}', [SupplierController::class, 'destroy'])->name('supplierboard.delete');