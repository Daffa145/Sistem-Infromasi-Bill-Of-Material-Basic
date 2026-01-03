<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id();
            $table->string('id_supplier',25)->nullable();
            $table->string('jenis',50)->nullable();
            $table->string('perusahaan',50)->nullable();
            $table->string('alamat1',100)->nullable();
            $table->string('kontak',100)->nullable();
            $table->string('tlp1',16)->nullable();
            $table->string('tlp2',16)->nullable();
            $table->string('tlp3',16)->nullable();
            $table->string('fax',25)->nullable();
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
        Schema::dropIfExists('supplier');
    }
}
