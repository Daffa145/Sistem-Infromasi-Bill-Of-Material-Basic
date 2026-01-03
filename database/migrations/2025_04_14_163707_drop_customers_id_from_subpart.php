<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropCustomersIdFromSubpart extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subpart', function (Blueprint $table) {
            if (Schema::hasColumn('subpart', 'customer_id')) {
                $table->dropForeign(['customer_id']); // nama kolom FK
                $table->dropColumn('customer_id');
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
               $table->unsignedBigInteger('customer_id')->nullable();
               $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
   
        });
    }
}
