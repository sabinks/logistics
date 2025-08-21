<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\InHwStock;
use App\InZteStock;

class InstockController extends Controller
{
    public function create(Request $request){

        $site = $request->site;
        // ['date', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqserial', 'eqfrom', 'eqinrem', 'eqqty', 'eqrem', 'eqdo'];
        $result = '';
        if($site == "HW"){
            global $result; $result = new InHwStock;
        }
        else if($site == "ZTE"){
            global $result; $result = new InZteStock;
        }
        else if($site == "DG"){
            global $result; $result = new InDgStock();
        }
    	
    	$result->date = $request->date;		$result->eqcat = $request->eqcat;		$result->eqcatslug = $request->eqcatslug;
    	$result->eqid = $request->eqid;		$result->eqname = $request->eqname;		$result->eqserial = $request->eqserial;
    	$result->eqfrom = $request->eqfrom;		$result->eqinrem = $request->eqinrem;		$result->eqqty = $request->eqqty;
    	$result->eqrem = $request->eqrem;		$result->eqdo = $request->eqdo;
    	$result->save();
    	if(is_numeric($result->id))
    		return "success";
    	else
    		return "failure";
    }
    public function search(Request $request){
        $site = $request->site;
        if($site == "HW")
            $result = InHwStock::where('eqid', $request->eqid)->orderBy('id', 'DESC')->get();
        else if($site == "ZTE"){
            $result = InZteStock::where('eqid', $request->eqid)->orderBy('id', 'DESC')->get(); 
        }
        else if($site == "DG"){
            $result = InDgStock::where('eqid', $request->eqid)->orderBy('id', 'DESC')->get();   
        }
        if(empty($result))
            $result = "empty";
        return $result;
    }
  
}
