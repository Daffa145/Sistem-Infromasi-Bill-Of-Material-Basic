<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForeignKeysToBomTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bom', function (Blueprint $table) {
            // Tambah kolom jika belum ada
            if (!Schema::hasColumn('bom', 'part_id')) {
                $table->unsignedBigInteger('part_id')->nullable();
                $table->foreign('part_id')->references('id')->on('part')->onDelete('cascade');
            }

            if (!Schema::hasColumn('bom', 'subpart_id')) {
                $table->unsignedBigInteger('subpart_id')->nullable();
                $table->foreign('subpart_id')->references('id')->on('subpart')->onDelete('cascade');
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
        Schema::table('bom', function (Blueprint $table) {
            $table->dropForeign(['part_id']);
            $table->dropColumn('part_id');

            $table->dropForeign(['subpart_id']);
            $table->dropColumn('subpart_id');
        });
    }
}
