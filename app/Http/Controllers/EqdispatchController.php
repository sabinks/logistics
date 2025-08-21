<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Eqdispatch;

class EqdispatchController extends Controller
{
   public function create(Request $request){
   	$result = new Eqdispatch();
   	$result->sitename = $request->sitename;
   	$result->siteid = $request->siteid;
   	$result->bo = $request->bo;
   	$result->date = $request->date;
   	$result->urgency = $request->urgency;
   	$result->list = $request->list;
   	$result->save();
    	if(is_numeric($result->id))
    		return "success";
    	else
    		return "failure";
   }
   public function index(){
   	$result = Eqdispatch::orderBy('urgency', 'ASC')->orderBy('dispatch', 'ASC')->orderby('bo', 'ASC')->get();
   	if(empty($result))
         $result = "empty";
      return $result;
   }
    public function outChgValue(Request $request){
        $param  = $request->param;
        $id     = $request->id;
        $change  = $request->change;
        $result = Eqdispatch::find($id);
        $result[$param] = $change;
        $result->save();
        return "success";

    }
}
