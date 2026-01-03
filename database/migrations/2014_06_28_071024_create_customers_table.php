<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('id_customer',25)->nullable();
            $table->string('nama',50)->nullable();
            $table->string('alamat1',100)->nullable();
            $table->string('alamat2',100)->nullable();
            $table->string('provinsi',30)->nullable();
            $table->string('kontak',30)->nullable();
            $table->string('telepon',25)->nullable();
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
        Schema::dropIfExists('customers');
    }
}
