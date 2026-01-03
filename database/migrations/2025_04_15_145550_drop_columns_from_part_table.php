<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsFromPartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part', function (Blueprint $table) {
            $table->dropColumn(['berat_part', 'berat_scap']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('part', function (Blueprint $table) {
            // Pastikan sesuaikan tipe datanya dengan yang sebelumnya
            $table->float('berat_part')->nullable();
            $table->float('berat_scap')->nullable();
        });
    }
}
