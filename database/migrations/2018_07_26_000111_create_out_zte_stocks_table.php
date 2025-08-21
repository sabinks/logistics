<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOutZteStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('out_zte_stocks', function (Blueprint $table) {
            // "date":'', "eqserial":'', "site":'', "eqid":'', "eqname": '', "eqcat":'', "eqwhere":'',"eqstatus":'',"eqto":'', "eqqty":'', "eqdo":'', "eqrem":'None' 
            $table->increments('id');
            $table->date('date');
            // $table->string('site', 3);
            $table->string('eqcat', 20);
            $table->string('eqid', 10);
            $table->string('eqname', 100);
            $table->string('eqserial');
            $table->string('eqwhere');
            $table->string('eqstatus');
            $table->string('eqto');
            $table->string('eqqty');
            $table->string('eqdo');
            $table->string('eqrem');
 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('out_zte_stocks');
    }
}
