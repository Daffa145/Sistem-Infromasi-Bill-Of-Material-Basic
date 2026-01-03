<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropCustomersIdAndModelsIdFromSubpart extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subpart', function (Blueprint $table) {
            // Hapus foreign key dan kolom customers_id
            if (Schema::hasColumn('subpart', 'customers_id')) {
                $table->dropForeign(['customers_id']); // nama kolom FK
                $table->dropColumn('customers_id');
            }

            // Hapus foreign key dan kolom models_id
            if (Schema::hasColumn('subpart', 'models_id')) {
                $table->dropForeign(['models_id']);
                $table->dropColumn('models_id');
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
        Schema::table('subpart', function (Blueprint $table) {
            // Tambahkan kembali kolom customers_id
            $table->unsignedBigInteger('customers_id')->nullable();
            $table->foreign('customers_id')->references('id')->on('customers')->onDelete('cascade');

            // Tambahkan kembali kolom models_id
            $table->unsignedBigInteger('models_id')->nullable();
            $table->foreign('models_id')->references('id')->on('models')->onDelete('cascade');
        });
    }
}
