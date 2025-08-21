<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InZteStock extends Model
{
   protected $fillable = ['date', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqserial', 'eqfrom', 'eqinrem', 'eqqty', 'eqrem', 'eqdo'];
 
   public $timestamps = false;
}
