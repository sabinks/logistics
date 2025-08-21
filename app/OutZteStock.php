<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OutZteStock extends Model
{
   protected $fillable = ['date', 'eqid', 'eqcat', 'eqname', 'eqname', 'eqserial', 'eqwhere', 'eqto', 'eqstatus', 'eqqty', 'eqdo', 'eqrem'];
 
   public $timestamps = false;
}
