<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropForeignKeysFromProsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proses', function (Blueprint $table) {
                    // Hapus foreign key dan kolom customer_id
                    if (Schema::hasColumn('proses', 'customer_id')) {
                        $table->dropForeign(['customer_id']);
                        $table->dropColumn('customer_id');
                    }
        
                    // Hapus foreign key dan kolom models_id
                    if (Schema::hasColumn('proses', 'models_id')) {
                        $table->dropForeign(['models_id']);
                        $table->dropColumn('models_id');
                    }
        
                    // Hapus foreign key dan kolom part_id
                    if (Schema::hasColumn('proses', 'part_id')) {
                        $table->dropForeign(['part_id']);
                        $table->dropColumn('part_id');
                    }
                });
            
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proses', function (Blueprint $table) {
            // Tambahkan kembali kolom customer_id
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');

            // Tambahkan kembali kolom models_id
            $table->unsignedBigInteger('models_id')->nullable();
            $table->foreign('models_id')->references('id')->on('models')->onDelete('cascade');

            // Tambahkan kembali kolom part_id
            $table->unsignedBigInteger('part_id')->nullable();
            $table->foreign('part_id')->references('id')->on('part')->onDelete('cascade');
        });
    }
}
