<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInZteStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('in_zte_stocks', function (Blueprint $table) {
            $table->increments('id');
            // ['date', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqserial', 'eqfrom', 'eqinrem', 'eqqty', 'eqrem', 'eqdo'];
            $table->date('date');
            $table->string('eqcat', 20);
            $table->string('eqcatslug', 40);
            $table->string('eqid', 10);
            $table->string('eqname', 100);
            $table->string('eqserial');
            $table->string('eqfrom', 25);
            $table->string('eqinrem', 255)->nullable();
            $table->integer('eqqty');
            $table->string('eqrem', 255)->nullable();
            $table->string('eqdo', 20);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('in_zte_stocks');
    }
}
