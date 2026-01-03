<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToSubpart extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subpart', function (Blueprint $table) {
            
            
            $table->string('nama',25)->nullable();
            $table->string('nomor',25)->nullable();
            $table->string('process',35)->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subpart', function (Blueprint $table) {
           
            $table->dropcolumn(['nama']);
            $table->dropcolumn(['nomor']);
            $table->dropcolumn(['process']);
        });
    }
}
