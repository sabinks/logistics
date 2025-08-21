<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEquipmentlistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('equipmentlists', function (Blueprint $table) {
            $table->increments('id');
            $table->string('site', 3);
            $table->string('eqcat', 20);
            $table->string('eqcatslug', 40);
            $table->string('eqid', 10);
            $table->string('eqname', 100); 
            $table->string('eqremark', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('equipmentlists');
    }
}
