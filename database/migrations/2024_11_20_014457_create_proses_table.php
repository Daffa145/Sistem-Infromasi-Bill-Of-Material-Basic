<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proses', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('mesin',15)->nullable();
            $table->string('nopros',10)->nullable();
            $table->string('proses',35)->nullable();

            // Foreign keys
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('models_id');
            $table->unsignedBigInteger('part_id');
            $table->unsignedBigInteger('subpart_id');

            // Relationships
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('models_id')->references('id')->on('models')->onDelete('cascade');
            $table->foreign('part_id')->references('id')->on('part')->onDelete('cascade');
            $table->foreign('subpart_id')->references('id')->on('subpart')->onDelete('cascade');

            $table->timestamps(); // Created at & Updated at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proses');
    }
}
