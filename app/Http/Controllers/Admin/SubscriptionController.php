<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;

class SubscriptionController extends Controller
{


   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
  
    /** subscription plan function start */
    public function index(Request $request)
    { 
        $title = 'SubscriptionPlan';
          $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];        
        $data = SubscriptionPlan::where('status',1)->get(); 
        
        return view('admin.subscription.index',compact('data', 'title' ,'breadcrumbs'));
    } 
    /** subscription plan function end */
     

   /** edit subscription plan function start */
    public function editSubscriptionPlan($id)
    {
       try{
        // dd($id);
            $title = "Edit subscription plan";
            $data= SubscriptionPlan::find($id);
            return view('admin.subscription.edit',compact('title','data')); 
       }catch(\Exception $e){
             $msg = $e->getMessage();
             \Session::flash('warning', $msg);
             return redirect()->back()->withInput();
       } 
    }
   /** edit subscription plan function end */

   /** update subscription plan function start */
   public function updateSubscriptionPlan(Request $request){
    try{
       
        $plan_update = SubscriptionPlan::where('id',$request->id)->where('status',1)->first();
        $plan_update->amount = $request->amount ? $request->amount : $plan_update->amount;
        $plan_update->save();
        return redirect()->route('subscription.plan')->with('success_msg','Subscription plan amount updated successfully.');

    }catch(\Exception $e){
        return ['status' => 'false', 'message' => $e->getMessage()];
    }
   }
   /** update subscription plan function start */


  
    /** status update function start */
    public function status(Request $request)
    {
        $id = $request->id;
        $row = SubscriptionPlan::whereId($id)->first();
       
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json(['success' => 'Plan status changed successfully.', 'val' => $row->status]);
    }
    /** status update function end */

}
