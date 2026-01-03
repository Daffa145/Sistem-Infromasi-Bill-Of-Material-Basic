<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part', function (Blueprint $table) {
            $table->id();
            $table->string('gambar_part1')->nullable();
            $table->string('no_part')->nullable();
            $table->string('namapart')->nullable();
            $table->string('gambar_subpart')->nullable();
            $table->string('vol_mth')->nullable();
            $table->string('process')->nullable();
            $table->string('supplier')->nullable();
            $table->string('kode')->nullable();
            $table->string('sub')->nullable();
            $table->string('assy')->nullable();
            $table->string('qty_pitem')->nullable();
            $table->string('qty_dies')->nullable();
            $table->string('tonage')->nullable();
            $table->string('press_mc_tonase')->nullable();
            $table->integer('dies_panjang')->nullable();
            $table->integer('dies_lebar')->nullable();
            $table->integer('dies_tinggi')->nullable();
            $table->string('weldspot')->nullable();
            $table->string('weldco')->nullable();
            $table->string('jigspot_weld')->nullable();
            $table->string('jigweld_assy')->nullable();
            $table->string('insp_jig')->nullable();
            $table->string('cf')->nullable();
            $table->integer('cycle_time')->nullable();
            $table->integer('t_mm')->nullable();
            $table->integer('width_mm')->nullable();
            $table->integer('length_mm')->nullable();
            $table->integer('pitch')->nullable();
            $table->integer('strip_coil')->nullable();
            $table->string('konsumsi')->nullable();
            $table->string('berat_part')->nullable();
            $table->string('berat_scap')->nullable();
            $table->string('remarks')->nullable();
            $table->string('customer_id')->nullable();
            $table->string('model_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
            Schema::dropIfExists('part');
        
    }
}
