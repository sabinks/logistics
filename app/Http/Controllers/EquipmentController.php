<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Equipmentlist;
use App\InOutHwSummary;
use App\InOutZteSummary;

class EquipmentController extends Controller
{
    public function search($eqid){
    		$result = Equipmentlist::where('eqid', $eqid)->pluck('eqname')->first();
    		if($result == "")
    			$result = "No Match Item";
    		return $result;
    }

    public function searchParam($eqcat,$site){
        $result[1] = Equipmentlist::where('eqcat', $eqcat)->where('site', $site)->pluck('eqname');
        $result[0] = Equipmentlist::where('eqcat', $eqcat)->where('site', $site)->pluck('eqid');
        if($result == "")
          $result = "No Match Item";
        return $result;
    }

    public function eqList($eqsite, $eqcat){
      if($eqcat != "ALL")
        $results = Equipmentlist::where('site', $eqsite)->where('eqcat', $eqcat)->get();
      else
        $results = Equipmentlist::where('site', $eqsite)->get();

      if($results == ""){
        $results = "No Match Item";
      }
      return $results;
    }

    public function create(Request $request){
    	$result = new Equipmentlist;
   		$result->site = $request->site;
   		$result->eqcat = $request->eqcat;  
   		$result->eqcatslug = $request->eqcatslug;
   		$result->eqid = $request->eqid;
   		$result->eqname = $request->eqname;
   		$result->eqremark = $request->eqremark;

   		$return = $result->save();

      if($request->site == "HW"){
        $item = new InOutHwSummary;
        $item->bfdate = "2000-01-01";
        $item->eqcat = $request->eqcat;
        $item->eqid = $request->eqid;
        $item->eqname = $request->eqname;
        $item->bf = $item->in = $item->out = $item->balance = $item->good = $item->fault = 0;
        $item->save();
      }else if($request->site == "ZTE"){
        $item = new InOutZteSummary;    
        $item->bfdate = "2000-01-01";
        $item->eqcat = $request->eqcat;
        $item->eqid = $request->eqid;
        $item->eqname = $request->eqname;
        $item->bf = $item->in = $item->out = $item->balance = $item->good = $item->fault = 0;
        $item->save();
      }
   		return "success";
    }
    public function index(){
    	$result = Equipmentlist::all();
    	return $result;
    }
    public function delete($id){
    	$result = Equipmentlist::find($id);
    	$result = $result->delete();
    	return "success";
    }
}

