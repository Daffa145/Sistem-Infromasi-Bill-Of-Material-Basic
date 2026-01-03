<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyModelsIdOnPartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part', function (Blueprint $table) {
            // Ubah tipe kolom models_id menjadi unsignedBigInteger
            $table->unsignedBigInteger('models_id')->change();

            // Tambahkan foreign key ke tabel models
            $table->foreign('models_id')->references('id')->on('models')->onDelete('cascade');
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
            // Drop foreign key terlebih dahulu
            $table->dropForeign(['models_id']);

            // (Opsional) Ubah kembali ke varchar jika perlu rollback
            $table->string('models_id')->change();
        });
    }
}
