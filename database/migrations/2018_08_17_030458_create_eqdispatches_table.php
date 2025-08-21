<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEqdispatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('eqdispatches', function (Blueprint $table) {
            // protected $fillable = ['date', 'sitename', 'siteid', 'bo', 'urgency', 'list', 'dispatch'];
            $table->increments('id');
            $table->date('date');
            $table->string('siteid', 10);
            $table->string('sitename', 50);
            $table->string('bo',10);
            $table->string('urgency', 10);
            $table->text('list');
            $table->string('dispatch',3)->default('No');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('eqdispatches');
    }
}
