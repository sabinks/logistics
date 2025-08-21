<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\InHwStock;
use App\InZteStock;
use App\InDgStock;
use App\InOutHwSummary;
use App\InOutZteSummary;
use App\InOutDgSummary;
use App\OutHwStock;
use App\OutZteStock;
use App\OutDgStock;
class ReportController extends Controller
{
    public function report($site){
    	if($site == "HW"){
    		// sumamry in = in stock quantity
    		$results = InOutHwSummary::all();
    		foreach($results as $result){
    			$eqid = $result->eqid;
    			$eqdate = $result->bfdate;
    			$inStockQty = InHwStock::where('date', '>=', $eqdate)->where('eqid', $eqid)->sum('eqqty');
                //need to put logic for outgoing spare with good/fault/replaced detail for summary
    			$temp = InOutHwSummary::where('eqid', $eqid)->first();
    			$temp->in = $inStockQty; 
    			$temp->save();   
    		}
    		$results = InOutHwSummary::orderBy('eqcat', 'ASC')->orderBy('eqname','ASC')->get();
    	}
    	else if($site == "ZTE"){
    		$results = InOutZteSummary::all();
    		foreach($results as $result){
    			$eqid = $result->eqid;
    			$eqdate = $result->bfdate;
    			$inStockQty = InZteStock::where('date', '>=', $eqdate)->where('eqid', $eqid)->sum('eqqty');
    			$temp = InOutZteSummary::where('eqid', $eqid)->first();
    			$temp->in = $inStockQty; 
    			$temp->save();
    		}
    		$results = InOutZteSummary::orderBy('eqcat', 'ASC')->orderBy('eqname','ASC')->get();
    	}
    	else if($site == "DG")
    		$result = InOutDgSummary::orderBy('eqname','ASC')->get();
    	return $results;
    }

    
   public function changeValue(Request $request){
        $id = $request->id;
        $site = $request->site;
        $change = $request->change;
        $param = $request->param;
        if($site == "HW"){
           $result = InOutHwSummary::find($id);
           $result[$param] = $change;
           $return = $result->save();
        }
        else if($site == "ZTE"){
           $result = InOutHwSummary::find($id);
           $result[$param] = $change;
           $return = $result->save();
        }
        return "success";
    }
}
