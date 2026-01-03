<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropSupplierIdFromSubpart extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subpart', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']); 
            
            // Hapus kolom supplier_id
            $table->dropColumn('supplier_id');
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
            $table->unsignedBigInteger('supplier_id');

            // Tambahkan kembali foreign key constraint
            $table->foreign('supplier_id')->references('id')->on('subpart')->onDelete('cascade');
        });
    }
}
