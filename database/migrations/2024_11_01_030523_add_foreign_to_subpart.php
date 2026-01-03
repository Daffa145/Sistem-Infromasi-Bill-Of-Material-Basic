<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForeignToSubpart extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subpart', function (Blueprint $table) {
            
            $table->unsignedBigInteger('models_id');
            $table->unsignedBigInteger('supplier_id');
            
            // Definisikan foreign key untuk setiap kolom
           
            $table->foreign('models_id')->references('id')->on('models')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on('supplier')->onDelete('cascade');
            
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
            
            $table->dropForeign(['models_id']);  // corrected from models_id to model_id
            $table->dropForeign(['supplier_id']);
            // Drop the columns as well if necessary
            $table->dropColumn([ 'models_id', 'supplier_id']);
        });
    }
}
