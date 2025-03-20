<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SubscriptionPayment;
use App\Models\ApiLog;
use App\Models\SubscriptionPlan;
use App\Models\Notification;
use Illuminate\Support\Facades\Validator;
use Config;
use Mail;  
use DB;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;




class InAppController extends Controller
{
   public $response = ['status' => false, 'message' => "", 'data' => []];
    public $status_code = 200;

    /*
        1. Cron for subscription management
    */
    public function subscriptionStatusCron(Request $request)
    {

        $current_date = Carbon::now('utc')->format('Y-m-d');

        $payments = SubscriptionPayment::select('subscription_payments.*', 'subscription_plans.time_limit', 'subscription_plans.duration', 'subscription_plans.plan_id as product_id')
        ->leftJoin('subscription_plans', 'subscription_plans.id', 'subscription_payments.plan_id')
        ->whereIn('subscription_payments.status', [1, 2])->where('subscription_payments.end_date', '<', $current_date)->get();

        $expired_users = [];
        foreach ($payments as $row) {

            $res = $this->checkPlanStatus($row->platform, $row->receipt,'restore');          

            if ($res['status']) {

                $start_date = $res['data']['start_date'];
                $end_date = $res['data']['end_date'];

                if ($end_date > $current_date) {
                    SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date,'status' => 1]);
                    User::whereId($row->user_id)->update(['is_premium' => '1', 'subscription_plan_id' => $row->plan_id]);
                } else {
                    array_push($expired_users, $row->user_id);
                    SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date, 'status' => 2]);
                    User::whereId($row->user_id)->update(['is_premium' => '0', 'subscription_plan_id' =>null]);
                }
            } else {    
                array_push($expired_users, $row->user_id);
                SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date, 'status' => 0]);
                User::whereId($row->user_id)->update(['is_premium' => '0', 'plan_id' => null]);
            }
        }
    }
    /** subscription cron function end */

    /** Subscription purchase plan function start*/
    public function purchasePlan(Request $request)
    {
        $rules = [
            'receipt' => 'required',
            'platform' => 'required|String|in:ANDROID,IOS',
            'plan_id' => 'required',
            'transaction_id'=>'required',           
            'amount' => 'required'
        ];      

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {            
            return response()->json([
                'status'=>false,
                'message'=>$validator->errors()->first(),
                'data'=>(object)[]
            ]);
        }
        $user_id = JWTAuth::parseToken()->authenticate()->id;
        // $userData = User::whereId($user_id)->first();
        if ($request->receipt && $this->check_receipt($request->receipt) > 0) {
            return response()->json([
                'status' => false, 
                'message' => 'Receipt already exists.', 
                'data' => (object)[]
            ]);
            // exit;
        }
       if($request->transaction && $this->check_transaction_id($request->transaction_id)>0){
            $user_subscription = SubscriptionPayment::where(['user_id' => $user_id, 'transaction_id' => $request->transaction_id])->first();
            if($user_subscription){
                return response()->json([
                    'status' => false, 
                    'message' => 'Transaction id is already exist.', 
                    'data' => (object)[]
                ]);
            }
        }
        else{

            $res = $this->checkPlanStatus($request->platform, $request->receipt,'purchase');  
            // print_r($res['data']['start_date']);
            // exit();
            if ($res['status']) { 
                
                $start_date = $res['data']['start_date'];
                // dd($res['data']['start_date']);

                $end_date = $res['data']['end_date'];

                // dd($start_date);

                //deactivate all the current active subscriptions
                SubscriptionPayment::where('user_id', $user_id)->update(['status' => 0]);       

                $plan = SubscriptionPlan::where('plan_id', $request->plan_id)->first();              
    
                $payment = new SubscriptionPayment;
                $payment->user_id = $user_id;
                $payment->transaction_id = $request->transaction_id;                
                $payment->platform = $request->platform;
                $payment->transaction_id = $request->transaction_id;
                $payment->start_date = $start_date;
                $payment->end_date = $end_date;
                $payment->plan_id = $plan->plan_id;
                $payment->amount = $request->amount ;
                $payment->status = 1;
    
                if ($request->platform == 'IOS') {
                    $payment->receipt = str_replace("%2B", "+", $request->receipt);
                } elseif ($request->platform == 'ANDROID') {
                    $payment->receipt = $request->receipt;
                }
                $payment->save();

                $count = '';
                if($request->plan_id == 'upgradevaultplanapp'){
                    $count = 25;
                }
                if($request->plan_id == 'largevaultplanapp'){
                    $count = 75;                    
                }
                if($request->plan_id == 'unlimitedvaultplanapp'){
                    $count = 100000;                    
                } 
                if($request->plan_id == 'upgradedmonthlyplan'){
                    $count = 25;
                }
                if($request->plan_id == 'largevaultmonthlyplan'){
                    $count = 75;                    
                }
                if($request->plan_id == 'unlimitedvaultmonthlyplan'){
                    $count = 100000;                    
                }

                // $user = User::whereId($user_id)->update(['is_premium' => '1', 'subscription_plan_id' => $plan->plan_id, 'firearm_count'=>$count]);

                $user = User::whereId($user_id)->first();
                $user->is_premium = 1;
                $user->is_free = 0;
                $user->subscription_plan_id = $plan->plan_id;
                $user->firearm_count= $count;
                $user->save();
                
                return response()->json([
                    'status' => true,
                    'message'=> "Plan successfully purchased",
                    'data'=> $user,
                ]);
                
            } else {
                return response()->json($res);
            }
        }
    }
    /** Subscription purchase plan function end*/    

    /**plan Restore function start  */
    public function restorePlan(Request $request)
    {
        $rules = [
            'receipt' => 'required',
            'platform' => 'required|String|in:ANDROID,IOS',
            // 'plan_id' => 'required',
            // 'start_date' => 'required',
            'amount' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $this->response['message'] = $validator->errors()->first();
            return response()->json($this->response, $this->status_code);
        }
        $user_id = JWTAuth::parseToken()->authenticate()->id;
        $userData = User::whereId($user_id)->first();   
         $isAlreadySubscribed = SubscriptionPayment::where('receipt', str_replace("%2B", "+", $request->receipt))->count();

        if($isAlreadySubscribed > 0){
            return response()->json(['status' => false, 'message' => 'No active subscription found.', 'data' => (object) []]);
        }
        $res = $this->checkPlanStatus($request->platform, $request->receipt,'restore');
        if ($res['status']) {
            
            $current_date = Carbon::now('utc')->format('Y-m-d');
            $start_date = strtotime($res['data']['start_date']);
            $end_date = strtotime($res['data']['end_date']);
             if($end_date < $current_date){
                return response()->json([
                    'status' => false, 
                    'message' => 'No active subscription found to restored.', 
                    'data' => (object) []
                ]);
            }
            //deactivate all the current active subscriptions
            SubscriptionPayment::where('user_id', $user_id)->update(['status' => 0]);

            $payment = SubscriptionPayment::where(['receipt' => $request->receipt, 'user_id' => $user_id])->first();           

            if (!$payment) {
                $payment = new SubscriptionPayment;
                $payment->user_id = $user_id;
            }
            $plan = SubscriptionPlan::where('plan_id', $res['data']['product_id'])->first();

            // $start_date = date('Y/m/d h:i:s', $request->start_date / 1000);

            $payment->platform = $request->platform;
            $payment->start_date = $start_date;
            $payment->end_date = $end_date;
            $payment->plan_id = $plan->id;
            $payment->status = 1;

            if ($request->platform == 'IOS') {
                $payment->receipt = str_replace("%2B", "+", $request->receipt);
            } elseif ($request->platform == 'ANDROID') {
                $payment->receipt = $request->receipt;
            }
            $payment->save();
            $count = '';
            if($request->plan_id == 'upgradevaultplanapp' || $request->plan_id == 'upgradedmonthlyplan'){
                $count = 25;
            }
            if($request->plan_id == 'largevaultplanapp' || $request->plan_id == 'largevaultmonthlyplan'){
                $count = 75;                    
            }
            if($request->plan_id == 'unlimitedvaultplanapp' || $request->plan_id == 'unlimitedvaultmonthlyplan'){
                $count = 100000;                    
            } 
            // if($request->plan_id == 'upgradedmonthlyplan'){
            //     $count = 25;
            // }
            // if($request->plan_id == 'largevaultmonthlyplan'){
            //     $count = 75;                    
            // }
            // if($request->plan_id == 'unlimitedvaultmonthlyplan'){
            //     $count = 100000;                    
            // }          

            
            $user = User::whereId($user_id)->first();
            $user->is_premium = 1;
            $user->is_free = 0;
            $user->subscription_plan_id = $plan->plan_id;
            $user->firearm_count=$count;
            $user->save();
            return response()->json([
                'status' => true,
                'message'=> "Plan successfully restored",
                'data'=> $user,
            ]);

        } else {
            return response()->json($res);
        }
    }
    /**plan Restore function end  */

    /** receipt check function start*/
    public function check_receipt($receipt)
    {
        return SubscriptionPayment::where(['receipt' => $receipt])->count();
    }
    /** receipt check function end*/

    //check_transaction_id if used already
    public function check_transaction_id($transaction_id)
    {
        return SubscriptionPayment::where(['transaction_id' => $transaction_id])->count();
    }
    /** check_transaction_id if used already end */


    /** check plan receipt status function start*/
    public function checkPlanStatus($platform, $receipt_data, $plan_type)
    {
        $plan_status = ['status' => false, 'data' => []];
        if ($platform == 'IOS') {

            // $sharedSecret = base9_decode(config('constants.ios_shared_secret_value'), config('constants.ios_shared_secret_salt')); // Generated in iTunes Connect's In-App Purchase menu 
           
            $sharedSecret = Config::get('constants.ios_secret_key');

            $data = [
                'receipt-data' => $receipt_data,
                'password' => $sharedSecret,
            ];
            // dd($data);

            $live_url = "https://buy.itunes.apple.com/verifyReceipt"; // for production
            $sanbox_url =  "https://sandbox.itunes.apple.com/verifyReceipt"; // for sandbox

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_URL, $live_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            $encodedResponse = curl_exec($ch);
            curl_close($ch);
            $decodeResponse = json_decode($encodedResponse, TRUE);
            $applestatus1 = $decodeResponse['status'];

            if ($applestatus1 == 21007) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_URL, $sanbox_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                $encodedResponse = curl_exec($ch);
                curl_close($ch);
                $decodeResponse = json_decode($encodedResponse, TRUE);
                $applestatus1 = $decodeResponse['status'];
            }
           

            if ($applestatus1 == 21002 ) {
                // throw new \Exception('Invalid receipt code 21002');
                return  $data = ['status' => false, 'message' => 'Receipt is not valid.', 'data' => (object)[]];
            } 
            elseif($applestatus1 == 21003){
                return  $data = ['status' => false, 'message' => 'Receipt is incompleted.', 'data' => (object)[]];

            }
            else if ($applestatus1 == 21007) {

                return $data = ['status' => false, 'message' => 'This receipt is from the test environment, but it was sent to the production environment for verification. Send it to the test environment instead.', 'data' => (object)[]];

            } else if ($applestatus1 == 21008) {
                return $data = ['status' => false, 'message' => 'This receipt is from the production environment, but it was sent to the test environment for verification. Send it to the production environment instead.', 'data' => (object)[]];

            } 
            else {

                $plan_status['status'] = true;
                if($plan_type == 'purchase'){
                    foreach ($decodeResponse['receipt']['in_app'] as $purchase) {
                        $transaction_id = $purchase['transaction_id'];
                        $product_id = $purchase['product_id'];
                        // $start_date = date("Y-m-d", strtotime($purchase['purchase_date']));

                        $start_date = date("Y-m-d", $purchase['purchase_date_ms'] / 1000);
                        $end_date = date("Y-m-d", $purchase['expires_date_ms'] / 1000);
                    }
                }else{
                        $transaction_id = $decodeResponse['latest_receipt_info'][0]['transaction_id'];
                        $product_id = $decodeResponse['latest_receipt_info'][0]['product_id'];
                        // $start_date = date("Y-m-d", strtotime($decodeResponse['latest_receipt_info'][0]['purchase_date']));

                        $start_date = date("Y-m-d", $decodeResponse['latest_receipt_info'][0]['purchase_date_ms'] / 1000);
                        $end_date = date("Y-m-d", $decodeResponse['latest_receipt_info'][0]['expires_date_ms'] / 1000);
                }
                
                $plan_status['data'] = ['start_date' => $start_date, 'end_date' => $end_date, 'transaction_id' => $transaction_id, 'product_id' => $product_id];
            }
        }elseif ($platform == 'ANDROID') {
            $pathToServiceAccountJsonFile = public_path() . '/inapp_android.json';

            $googleClient = new \Google_Client();
            $googleClient->setScopes([\Google_Service_AndroidPublisher::ANDROIDPUBLISHER]);
            $googleClient->setApplicationName(env('APP_NAME'));
            $googleClient->setAuthConfig($pathToServiceAccountJsonFile);

            $googleAndroidPublisher = new \Google_Service_AndroidPublisher($googleClient);
            $validator = new \ReceiptValidator\GooglePlay\Validator($googleAndroidPublisher);

            $receipt = json_decode($receipt_data);
            try {
                $response = $validator->setPackageName($receipt->packageName)
                    ->setProductId($receipt->productId)
                    ->setPurchaseToken($receipt->purchaseToken)
                    ->validateSubscription();

                foreach ((array)$response as $key => $value) {
                    foreach ((array)$value as $key_inner => $value_inner) {
                        if ($key_inner == "startTimeMillis") {
                            $plan_status['data']['start_date'] = date("Y-m-d", $value_inner / 1000);
                        }
                        if ($key_inner == "expiryTimeMillis") {
                            $plan_status['data']['end_date'] = date("Y-m-d", $value_inner / 1000);
                        }
                    }
                }
                $plan_status['status'] = true;
                $plan_status['data']['product_id'] = $receipt->productId;

            } catch (\Exception $e) {
                // var_dump($e->getMessage());
                return  $data = ['status' => false, 'message' => $e->getMessage(), 'data' => []];
                // example message: Error calling GET ....: (404) Product not found for this application.
            }
        }
        return $plan_status;
    }
    /** check plan receipt status function end*/

      /** check free trail function start*/
      public function checkFreeTrialExpiry(Request $request)
      {
          $current_date = Carbon::now()->subDays(14)->format('Y-m-d H:i:s');    
          // dd($current_date);    
          $users = User::where(['is_free' => 1])->where('created_at','<=',$current_date)->get();
          foreach($users as $user){       
              $user->is_premium = 0;
              $user->is_free = 0;
              $user->save();
          }       
      }
      /** check free trail function end*/
    
   


   
    

}
