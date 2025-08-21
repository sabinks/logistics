<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Equipmentlist extends Model
{
	protected $fillable = ['site', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqremark'];
 
   public $timestamps = false;
}
