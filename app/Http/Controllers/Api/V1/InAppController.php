<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SubscriptionPayment;
use App\Models\ApiLog;
use App\Models\SubscriptionPlan;
use App\Models\Notification;
use Validator;
use Config;
use Mail;  
use DB;
use JWTAuth;
use Google\Client;

class InAppController extends Controller
{
   public $response = ['status' => false, 'message' => "", 'data' => []];
    public $status_code = 200;

    /*
        1. Cron for subscription management
    */
    public function subscriptionStatusCron(Request $request)
    {
        $payments = SubscriptionPayment::select('subscription_payments.*', 'subscription_plans.time_limit', 'subscription_plans.duration')
            ->leftJoin('subscription_plans', 'subscription_plans.id', 'subscription_payments.plan_id')
            ->where('subscription_payments.status', 1)->where('subscription_payments.end_date', '<=', date('Y-m-d'))->get();

        $expired_users = [];
        foreach ($payments as $row) {

            $res = $this->checkPlanStatus($row->platform, $row->receipt);          
          
            $start_date = $res['data']['start_date'];
            $end_date = date('Y-m-d', strtotime("$start_date + $row->time_limit $row->duration"));
            if ($res['status']) {
                if ($end_date > date('Y-m-d')) {
                    SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date]);
                    User::whereId($row->user_id)->update(['is_premium' => '1', 'subscription_plan_id' => $row->plan_id]);
                } else {
                    array_push($expired_users, $row->user_id);
                    SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date, 'status' => 0]);
                    User::whereId($row->user_id)->update(['is_premium' => '0', 'suscription_plan_id' =>null]);
                }
            } else {
                array_push($expired_users, $row->user_id);
                SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date, 'status' => 0]);
                User::whereId($row->user_id)->update(['is_premium' => '0', 'suscription_plan_id' => null]);
            }
        }


        // $extra_data = ['title' => 'Plan Expired', 'message' => "Your plan is expired. Please renew to utilize the complete features.", 'action' => 'PLAN_EXPIRED'];

        // foreach ($expired_users as $val) {
        //     // $this->sendNotification([$val], $extra_data);
        //     $notification_arr = [
        //         'user_id' => $val,
        //         'sender_id' => 0,
        //         'title' => 'omni-eagle',
        //         'notification_type' => 'plan_expired',
        //         'message' => 'Your plan is expired. Please renew to utilize the complete features.',
        //     ];

        //     // Notifications::create($notification_arr);
        //     sendNotification($notification_arr);
        // }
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
            $res = $this->checkPlanStatus($request->platform, $request->receipt);  

            if ($res['status']) {    
                $payment = SubscriptionPayment::where('user_id', $user_id)->first();    
                if (!$payment) {
                    $payment = new SubscriptionPayment;
                    $payment->user_id = $user_id;
                    $payment->transaction_id = $request->transaction_id;
                }
                $plan = SubscriptionPlan::where('plan_id', $request->plan_id)->first();
                // dd($plan);
    
                $start_date = date('Y/m/d h:i:s');
                // dd($start_date);
                $payment->platform = $request->platform;
                $payment->transaction_id = $request->transaction_id;
                $payment->start_date = $start_date;
                $payment->end_date = date('Y-m-d', strtotime("$start_date + $plan->time_limit $plan->duration"));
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
                    $count =null;                    
                }             
                // $user = User::whereId($user_id)->update(['is_premium' => '1', 'subscription_plan_id' => $plan->plan_id, 'firearm_count'=>$count]);
                $user = User::whereId($user_id)->first();
                $user->is_premium = 1;
                $user->subscription_plan_id = $plan->plan_id;
                $user->firearm_count=$count;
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

        $res = $this->checkPlanStatus($request->platform, $request->receipt);
        if ($res['status']) {

            $payment = SubscriptionPayment::where('user_id', $user_id)->first();

            if (!$payment) {
                $payment = new SubscriptionPayment;
                $payment->user_id = $user_id;
            }
            $plan = SubscriptionPlan::where('plan_id', $res['data']['product_id'])->first();

            $start_date = date('Y/m/d h:i:s', $request->start_date / 1000);

            $payment->platform = $request->platform;
            $payment->start_date = $start_date;
            $payment->end_date = date('Y-m-d', strtotime("$start_date + $plan->time_limit $plan->duration"));
            $payment->plan_id = $plan->id;
            $payment->status = 1;

            if ($request->platform == 'IOS') {
                $payment->receipt = str_replace("%2B", "+", $request->receipt);
            } elseif ($request->platform == 'ANDROID') {
                $payment->receipt = $request->receipt;
            }
            $payment->save();
            $count = '';
            if( $res['data']['product_id'] == 'upgradevaultplanapp'){
                $count = 25;
            }
            if( $res['data']['product_id'] == 'largevaultplanapp'){
                $count = 75;                    
            }
            if( $res['data']['product_id'] == 'unlimitedvaultplanapp'){
                $count = null;                    
            }             

            // User::whereId($user_id)->update(['is_premium' => '1', 'subscription_plan_id' => $res['data']['product_id'],'firearm_count'=>$count]);
            $user = User::whereId($user_id)->first();
            $user->is_premium = 1;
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
    public function checkPlanStatus($platform, $receipt_data)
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

            // $url1 = "https://buy.itunes.apple.com/verifyReceipt"; // for production
            $url1 =  "https://sandbox.itunes.apple.com/verifyReceipt"; // for sandbox

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_URL, $url1);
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
                curl_setopt($ch, CURLOPT_URL, $url1);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                $encodedResponse = curl_exec($ch);
                curl_close($ch);
                $decodeResponse = json_decode($encodedResponse, TRUE);
                $applestatus1 = $decodeResponse['status'];
            }
            // dd($applestatus1);

            if ($applestatus1 == 21002 ) {
                // throw new \Exception('Invalid receipt code 21002');
                return  $data = ['status' => false, 'message' => 'Receipt is not valid.', 'data' => []];
            } 
            elseif($applestatus1 == 21003){
                return  $data = ['status' => false, 'message' => 'Receipt is incompleted.', 'data' => []];

            }else {

                $plan_status['status'] = true;

                foreach ($decodeResponse['receipt']['in_app'] as $purchase) {
                    $transaction_id = $purchase['transaction_id'];
                    $product_id = $purchase['product_id'];
                    $start_date = date("Y-m-d", strtotime($purchase['purchase_date']));
                }

                $plan_status['data'] = ['start_date' => $start_date, 'transaction_id' => $transaction_id, 'product_id' => $product_id];
            }
        } elseif ($platform == 'ANDROID') {
            $google_secret = public_path() . '/inapp_android.json';

            // $googleClient = new \Google\Client();
            // $googleClient->setScopes([\Google_Service_AndroidPublisher::ANDROIDPUBLISHER]);
            // $googleClient->setApplicationName(env('APP_NAME'));
            // $googleClient->setAuthConfig($pathToServiceAccountJsonFile);
            // $googleAndroidPublisher = new \Google_Service_AndroidPublisher($googleClient);
            // $validator = new \ReceiptValidator\GooglePlay\Validator($googleAndroidPublisher);

            $client = new \Google_Client();
            $client->setApplicationName(env('APP_NAME'));
            $client->setAuthConfig(json_decode($google_secret, true));
            $client->setScopes([\Google_Service_AndroidPublisher::ANDROIDPUBLISHER]);
            $googleAndroidPublisher = new \Google_Service_AndroidPublisher($client);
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
                    }
                }
                $plan_status['status'] = true;
            } catch (\Exception $e) {
                return  $data = ['status' => false, 'message' => $e->getMessage(), 'data' => []];
                // example message: Error calling GET ....: (404) Product not found for this application.
            }
        }
        return $plan_status;
    }
    /** check plan receipt status function end*/
    
    /** get plan list function start*/
    public function getPlanList(Request $request)           
    { 
        try {
            $subscriptions = SubscriptionPlan::where('status',1)->orderBy('id', 'DESC')->get();

            if (count($subscriptions) > 0) {
                return response()->json(['status' => true, 'message' => 'Subscription List', 'data' => $subscriptions]);
            } else {
                return response()->json(['status' => false, 'message' => 'No Record Found', 'data' => $subscriptions]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => []]);
        }
    }
    /** get plan list function end*/


    /** check free trail function start*/
    public function checkFreeTrialExpiry(Request $request)
    {
        $users = User::where(['is_premium' => 1])->where('is_free',1)->get();
        foreach($users as $user){
            $currentDate = \Carbon\Carbon::now();
         
            //add 15 Days in registeration date
            $extendedregisterdDate = \Carbon\Carbon::createFromFormat('Y-m-d', $user->created_at->format('Y-m-d'))->addWeek(2);

            if ($currentDate->gte($extendedregisterdDate)){
                $user->is_premium = 0; 
                $user->is_free = 0;
                $user->save();
             
            }
        }
    }
    /** check free trail function end*/
    

}
