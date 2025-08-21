<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InOutZteSummary extends Model
{
   protected $fillable = ['dfdate', 'eqcat', 'eqid', 'eqname', 'bf', 'in', 'out', 'balance', 'good', 'fault'];
 
   public $timestamps = false;
}
