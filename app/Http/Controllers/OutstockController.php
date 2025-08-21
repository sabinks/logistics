<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\OutHwStock;
use App\OutZteStock;
use App\OutDgStock;

class OutstockController extends Controller
{
    public function create(Request $request){
    	
        // $request->site for site selection HW/ZTE/DG
    	// ['date', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqserial', 'eqfrom', 'eqinrem', 'eqqty', 'eqrem', 'eqdo'];
        $boolQty = false; 
        $string = $request->eqserial;

        if($string == "NA"){
            $boolQty = true;
            $len = 1;
        }else{
            $len = $request->eqqty;
            $boolQty = false;
            $strings = explode("/", $string);
        }
        for($i = 0; $i < $len; $i++){
            $result ;
            $site = $request->site;
            if($site == "HW"){
                global $result; $result = new OutHwStock;
            }else if($site == "ZTE"){
                global $result; $result = new OutZteStock;
            }
            $result->date = $request->date;          $result->eqid = $request->eqid;            $result->eqcat = $request->eqcat;
            $result->eqname = $request->eqname;     
            $result->eqwhere = $request->eqwhere;    $result->eqto = $request->eqto;           
            $result->eqstatus = $request->eqstatus;  $result->eqdo = $request->eqdo;             $result->eqrem = $request->eqrem;
            if($boolQty == true){
                $result->eqserial = $request->eqserial;
                $result->eqqty = $request->eqqty;
                $result->save();
            }else{
                $result->eqserial = $strings[$i];
                $result->eqqty = 1; 
                $result->save();     
            }
               
         }
         // return $i;
    	if(is_numeric($result->id))
    		return "success";
    	else
    		return "failure";
    }
    public function search(Request $request){
        $site = $request->site;
        if($site == "HW"){
            $result = OutHwStock::where('eqid', $request->eqid)->orderBy('id', 'DESC')->get();
        }else if($site == "ZTE"){
            $result = OutZteStock::where('eqid', $request->eqid)->orderBy('id', 'DESC')->get();
        }

        if(empty($result))
            $result = "empty";
        return $result;
    }
    public function outChgValue(Request $request){
        $site   = $request->site;
        $param  = $request->param;
        $id     = $request->id;
        $change  = $request->change;
        $result = '';
        if($site == "HW"){
            global $result; $result = OutHwStock::find($id);
        }else if($site == "ZTE"){
            global $result; $result = OutZteStock::find($id);
        }else if($site == "DG"){
            global $result; $result = OutDgStock::find($id);
        }

        $result[$param] = $change;
        $result->save();
        return "success";

    }
  
}
