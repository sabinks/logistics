<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Eqdispatch extends Model
{
   protected $fillable = ['date', 'sitename', 'siteid', 'bo', 'urgency', 'list', 'dispatch'];
 
   public $timestamps = false;
}
