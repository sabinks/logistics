<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInOutHwSummariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('in_out_hw_summaries', function (Blueprint $table) {
            // ['dfdate', 'eqcat', 'eqid', 'eqname', 'bf', 'in', 'out', 'balance', 'good', 'fault']
            $table->increments('id');
            $table->date('bfdate')->nullable();
            $table->string('eqcat', 20);
            $table->string('eqid', 10);
            $table->string('eqname', 100);
            $table->integer('bf');
            $table->integer('in');
            $table->integer('out');
            $table->integer('balance');
            $table->integer('good');
            $table->integer('fault');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('in_out_hw_summaries');
    }
}
