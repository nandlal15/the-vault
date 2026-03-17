<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Config;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\ApiLog;
use App\Models\PromoCode;


use ReceiptValidator\iTunes\Validator as iTunesValidator;
use ReceiptValidator\GooglePlay\Validator as PlayValidator;

class InAppController extends Controller
{

    public $response = ['status' => false, 'message' => "", 'data' => []];
    public $status_code = 200;


    // 1. Cron for subscription management
    public function subscriptionStatusCron(Request $request)
    {
        $current_date = Carbon::now('utc')->format('Y-m-d');

        $payments = SubscriptionPayment::select('subscription_payments.*', 'subscription_plans.time_limit', 'subscription_plans.duration', 'subscription_plans.plan_id as product_id')
            ->leftJoin('subscription_plans', 'subscription_plans.id', 'subscription_payments.plan_id')
            ->whereIn('subscription_payments.status', [1, 2])->where('subscription_payments.end_date', '<', $current_date)->get();

        $expired_users = [];
        foreach ($payments as $row) {

            $res = $this->checkPlanStatus($row->platform, $row->receipt, 'cron', $row->product_id);

            if ($res['status']) {

                $start_date = $res['data']['start_date'];
                $end_date = $res['data']['end_date'];

                if ($end_date >= $current_date) {
                    SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date, 'status' => 1]);
                    User::whereId($row->user_id)->update(['is_premium' => '1', 'subscription_plan_id' => $row->plan_id, 'is_subscription_expired' => 0]);
                    $data = [
                        'transaction_id' => $res['data']['transaction_id'] ?? null,
                        'subscription_product_id' => $request->plan_id,
                        'amount' => $request->amount,
                        'event_type' => 'renewal'
                    ];
                    $this->recordPurchaseAttribution($row->user_id, $data);
                } else {
                    array_push($expired_users, $row->user_id);
                    SubscriptionPayment::whereId($row->id)->update(['start_date' => $start_date, 'end_date' => $end_date, 'status' => 2]);
                    User::whereId($row->user_id)->update(['is_premium' => '0', 'subscription_plan_id' =>null, 'is_subscription_expired' => 1]);
                    $data = [
                        'transaction_id' => $res['data']['transaction_id'] ?? null,
                        'subscription_product_id' => $request->plan_id,
                        'amount' => $request->amount,
                        'event_type' => 'expired'
                    ];
                    $this->recordPurchaseAttribution($row->user_id, $data);
                }
            } else {
                array_push($expired_users, $row->user_id);
                SubscriptionPayment::whereId($row->id)->update(['status' => 0]);
                User::whereId($row->user_id)->update(['is_premium' => '0', 'subscription_plan_id' =>null, 'is_subscription_expired' => 1]);
                $data = [
                    'transaction_id' => $res['data']['transaction_id'] ?? null,
                    'subscription_product_id' => $request->plan_id,
                    'amount' => $request->amount,
                    'event_type' => 'expired'
                ];
                $this->recordPurchaseAttribution($row->user_id, $data);
            }
        }
    }

    // 2. Purchase Plan
    public function purchasePlan(Request $request)
    { 
        $rules = [
            'receipt' => 'required',
            'platform' => 'required|String|in:ANDROID,IOS',
            'plan_id' => 'required',
            'transaction_id'=>'required',           
            'amount' => 'required',
            'promo_code'=>'nullable'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {            
            return response()->json([
                'status'=>false,
                'message'=>$validator->errors()->first(),
                'data'=>(object)[]
            ]);
        }
        $user_id  = JWTAuth::parseToken()->authenticate()->id;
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
        }else{
            $res = $this->checkPlanStatus($request->platform, $request->receipt, 'purchase', $request->plan_id);

            // $api_log = new ApiLog();
            // $api_log->user_id = $user_id;
            // $api_log->uri = "purchasePlan";
            // $api_log->request  = (json_encode($res));
            // $api_log->save();


            if ($res['status']) {

                $start_date = $res['data']['start_date'];
                $end_date = $res['data']['end_date'];

                //deactivate all the current active subscriptions
                SubscriptionPayment::where('user_id', $user_id)->update(['status' => 0]);

                $plan = SubscriptionPlan::where('plan_id', $request->plan_id)->first();
                // $start_date = date('Y/m/d h:i:s', $start_date);

                $payment = new SubscriptionPayment;
                $payment->user_id = $user_id;
                $payment->transaction_id = $request->transaction_id;                
                $payment->platform = $request->platform;
                $payment->transaction_id = $request->transaction_id;
                $payment->start_date = $start_date;
                $payment->end_date = $end_date;
                $payment->plan_id = $plan->plan_id;
                $payment->amount = $request->amount ;
                $payment->promo_code = $request->promo_code;
                $payment->status = 1;

                if ($request->platform == 'IOS') {
                    $payment->receipt = str_replace("%2B", "+", $request->receipt);
                } elseif ($request->platform == 'ANDROID') {
                    $payment->receipt = $request->receipt;
                }
                $payment->save();

                    $count = 5;
                    if($request->plan_id == 'smallstash' || $request->plan_id == 'smallstashyearly'){
                        $count = 10;
                    }
                    if($request->plan_id == 'upgradevaultplanapp' || $request->plan_id == 'upgradedmonthlyplan'){
                        $count = 25;
                    }                    
                    if($request->plan_id == 'largevaultplanapp' || $request->plan_id == 'largevaultmonthlyplan'){
                        $count = 75;                    
                    }
                    if($request->plan_id == 'unlimitedvaultplanapp' || $request->plan_id == 'unlimitedvaultmonthlyplan'){
                        $count = 100000;                    
                    }     

                    $user = User::whereId($user_id)->first();
                    $user->is_premium = 1;
                    $user->is_free = 0;
                    $user->subscription_plan_id = $plan->plan_id;
                    $user->firearm_count= $count;                    
                    $user->save();

                    if($request->promo_code){
                        $promoCode = new PromoCode();
                        $promoCode->user_id = $user_id;
                        $promoCode->promo_code = $request->promo_code;
                        $promoCode->save();
                    }

                    $data = [
                        'transaction_id' => $res['data']['transaction_id'] ?? null,
                        'subscription_product_id' => $request->plan_id,
                        'amount' => $request->amount,
                        'event_type' => 'purchase'
                    ];

                    $this->recordPurchaseAttribution($user_id, $data);
                                       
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


    // 3. Check if user is subscribed
    public function checkSubscriptionStatus(Request $request)
    {

        $is_subscribed = JWTAuth::parseToken()->authenticate()->is_premium;

        if ($is_subscribed) {
            $message = Config::get('message-constants.SUBSCRIPTION_ACTIVE');
        } else {
            $message = Config::get('message-constants.SUBSCRIPTION_EXPIRED');
        }
        $status = $is_subscribed ? true : false;

        $this->response['status'] = true;
        $this->response['message'] = $message;
        $this->response['data'] = ['is_subscribed' => $status];

        return response()->json($this->response, $this->status_code);
    }

    // 4. Purchase Restore
    public function restorePlan(Request $request)
    {
        $rules = [
            'receipt' => 'required',
            'platform' => 'required|String|in:ANDROID,IOS',
            // 'plan_id' => 'required',
            // 'start_date' => 'required',
            'amount' => 'required',
            'promo_code'=>'nullable'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {            
            $this->response['message'] = $validator->errors()->first();
            return response()->json($this->response, $this->status_code);
        }
        $user_id  = JWTAuth::parseToken()->authenticate()->id;       


        $receipt = $request->receipt;

        $isAlreadySubscribed = SubscriptionPayment::where('receipt', str_replace("%2B", "+", $request->receipt))
        ->count();     

        if($isAlreadySubscribed > 0){
            return response()->json(['status' => false, 'message' => 'No active subscription found.', 'data' => (object)[]]);
        }

        $res = $this->checkPlanStatus($request->platform, $receipt, 'restore');       


        if ($res['status']) {
            $plan = SubscriptionPlan::where('plan_id', $res['data']['product_id'])->first();

            $current_date = Carbon::now('utc')->format('Y-m-d');
            // $start_date = strtotime($res['data']['start_date']);
            // $end_date = strtotime($res['data']['end_date']);

            $start_date = $res['data']['start_date'];
            $end_date = $res['data']['end_date'];

            // $api_log = new ApiLog();
            // $api_log->user_id = $user_id;
            // $api_log->uri = "restore plan already plan purchase case1";
            // $api_log->request  = $current_date;
            // $api_log->save();   


            // $api_log = new ApiLog();
            // $api_log->user_id = $user_id;
            // $api_log->uri = "restore plan already plan purchase case2";
            // $api_log->request  = $start_date;
            // $api_log->save(); 


            // $api_log = new ApiLog();
            // $api_log->user_id = $user_id;
            // $api_log->uri = "restore plan already plan purchase case3";
            // $api_log->request  = $end_date;
            // $api_log->save();   


            // if($end_date < strtotime($current_date)){
            if($end_date < $current_date){
                return response()->json([
                    'status' => false, 
                    'message' => 'No active subscription found to restored.', 
                    'data' => (object) []
                ]);
            }

            //deactivate all the current active subscriptions
            SubscriptionPayment::where('user_id', $user_id)->update(['status' => 0]);

            $payment = SubscriptionPayment::where(['receipt' => $receipt, 'user_id' => $user_id])->first();

            if(!$payment){
                $payment = new SubscriptionPayment;
                $payment->user_id = $user_id;
            }
            
            $payment->platform = $request->platform;
            $payment->start_date = $start_date;
            $payment->end_date = $end_date;
            $payment->plan_id = $plan->plan_id;
            $payment->promo_code = $request->promo_code;
            $payment->status = 1;

            if ($request->platform == 'IOS') {
                $payment->receipt = str_replace("%2B", "+", $request->receipt);
            } elseif ($request->platform == 'ANDROID') {
                $payment->receipt = $request->receipt;
            }
            $payment->save();
            $count = 5;
            if($request->plan_id == 'smallstash' || $request->plan_id == 'smallstashyearly'){
                $count = 10;
            }
            if($request->plan_id == 'upgradevaultplanapp' || $request->plan_id == 'upgradedmonthlyplan'){
                $count = 25;
            }                    
            if($request->plan_id == 'largevaultplanapp' || $request->plan_id == 'largevaultmonthlyplan'){
                $count = 75;                    
            }
            if($request->plan_id == 'unlimitedvaultplanapp' || $request->plan_id == 'unlimitedvaultmonthlyplan'){
                $count = 100000;                    
            }      

                    
            $user = User::whereId($user_id)->first();
            $user->is_premium = 1;
            $user->is_free = 0;
            $user->subscription_plan_id = $plan->plan_id;
            $user->firearm_count=$count;          
            $user->save();

            if($request->promo_code){
                $promoCode = new PromoCode();
                $promoCode->user_id = $user_id;
                $promoCode->promo_code = $request->promo_code;
                $promoCode->save();
            }

            $data = [
                'transaction_id' => $res['data']['transaction_id'] ?? null,
                'subscription_product_id' => $request->plan_id,
                'amount' => $request->amount,
                'event_type' => 'restore'
            ];
            $this->recordPurchaseAttribution($user_id, $data);

            return response()->json([
                'status' => true,
                'message'=> "Plan successfully restored.",
                'data'=> $user,
            ]);
        } else {
            return response()->json($res);
        }
    }

    // 5. Check Plan Status Function
    public function checkPlanStatus($platform, $receipt_data, $plan_type, $plan_id = "")
    {
        try {
            $plan_status = ['status' => false, 'data' => []];
            if ($platform == 'IOS') {

                $sharedSecret = Config::get('constants.ios_secret_key'); // Generated in iTunes Connect's In-App Purchase menu
                $data = [
                    'receipt-data' => $receipt_data,
                    'password'     => $sharedSecret,
                ];

                $sandbox_url =  "https://sandbox.itunes.apple.com/verifyReceipt"; // for sandbox
                $live_url = "https://buy.itunes.apple.com/verifyReceipt"; // for production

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
                    curl_setopt($ch, CURLOPT_URL, $sandbox_url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                    $encodedResponse = curl_exec($ch);

                    curl_close($ch);

                    $decodeResponse = json_decode($encodedResponse, TRUE);
                    $applestatus1   = $decodeResponse['status'];
                }

                if ($applestatus1 == 21002 || $applestatus1 == 21003) {
                    // throw new \Exception('Invalid receipt code 21002');
                    return  $data = ['status' => false, 'message' => Config::get('message-constants.RECEIPT_NOT_VALID'), 'data' => (object)[]];
                } else if ($applestatus1 == 21007) {

                    return $data = ['status' => false, 'message' => Config::get('message-constants.PASSED_SANDBOX_RECEIPT'), 'data' => (object)[]];

                } else if ($applestatus1 == 21008) {

                    return $data = ['status' => false, 'message' => Config::get('message-constants.PASSED_PRODUCTION_RECEIPT'), 'data' => (object)[]];

                } else {
                    $plan_status['status'] = true;

                    if($plan_type == 'purchase'){
                          

                            // $api_log = new ApiLog();
                            // $api_log->user_id = 123;
                            // $api_log->uri = "purchasePlan res------";
                            // $api_log->request  = (json_encode($decodeResponse));
                            // $api_log->save();


                        foreach ($decodeResponse['receipt']['in_app'] as $purchase) {
                            $transaction_id = $purchase['transaction_id'];
                            $product_id = $purchase['product_id'];
                            // $start_date = date("Y-m-d", strtotime($purchase['purchase_date']));

                            $start_date = date("Y-m-d", $purchase['purchase_date_ms'] / 1000);
                            if(isset($purchase['expires_date_ms'])){
                                $end_date = date("Y-m-d", $purchase['expires_date_ms'] / 1000);
                                $plan_status['data']['end_date'] = $end_date;

                                // $api_log = new ApiLog();
                                // $api_log->user_id = 123;
                                // $api_log->uri = "enddate";
                                // $api_log->request  = (json_encode($end_date));
                                // $api_log->save();

                            }
                        }
                    }else{

                         // Initialize variables
                         $transaction_id = null;
                         $product_id = null;
                         $start_date = null;
                         $end_date = null;
 
                         if ($plan_type == 'restore') {
                             // For restore: Take the latest subscription (first valid entry in latest_receipt_info)
                             foreach ($decodeResponse['latest_receipt_info'] as $receipt) {
 
                                 if (isset($receipt['expires_date_ms'])) {
                                     $transaction_id = $receipt['transaction_id'];
                                     $product_id = $receipt['product_id'];
                                     $start_date = date("Y-m-d", $receipt['purchase_date_ms'] / 1000);
                                     $end_date = date("Y-m-d", $receipt['expires_date_ms'] / 1000);
 
                                     $plan_status['data']['end_date'] = $end_date;
 
                                     break; // Stop at the first subscription (newest)
                                 }
                             }
                         } else if ($plan_type == 'cron' && $plan_id) {
 
                             // For cron: Find the specific subscription by product_id
                             foreach ($decodeResponse['latest_receipt_info'] as $receipt) {
                                 if (isset($receipt['expires_date_ms']) && $receipt['product_id'] == $plan_id) {
                                     $transaction_id = $receipt['transaction_id'];
                                     $product_id = $receipt['product_id'];
                                     $start_date = date("Y-m-d", $receipt['purchase_date_ms'] / 1000);
                                     $end_date = date("Y-m-d", $receipt['expires_date_ms'] / 1000);
 
                                     $plan_status['data']['end_date'] = $end_date;
 
                                     break;
                                 }
                             }
                         }
 
                         // Check if a valid subscription was found
                         if ($end_date === null) {
                             $message = $plan_type == 'cron'
                                 ? "Target subscription ($plan_id) not found in receipt data"
                                 : 'No active subscription found in receipt data';
                             return ['status' => false, 'message' => $message, 'data' => (object)[]];
                         }

                    }

                    $plan_status['data']['start_date'] = $start_date;
                    $plan_status['data']['transaction_id'] = $transaction_id;
                    $plan_status['data']['product_id'] = $product_id;

                }
            } elseif ($platform == 'ANDROID') {
                $pathToServiceAccountJsonFile = public_path() . '/inapp_android.json';

                $googleClient = new \Google_Client();
                $googleClient->setScopes([\Google_Service_AndroidPublisher::ANDROIDPUBLISHER]);
                $googleClient->setApplicationName(env('APP_NAME'));
                $googleClient->setAuthConfig($pathToServiceAccountJsonFile);

                $googleAndroidPublisher = new \Google_Service_AndroidPublisher($googleClient);
                $validator = new \ReceiptValidator\GooglePlay\Validator($googleAndroidPublisher);

                $receipt = json_decode($receipt_data);
                try {

                    if ($plan_type == 'product') {

                        $response = $validator->setPackageName($receipt->packageName)
                            ->setProductId($receipt->productId)
                            ->setPurchaseToken($receipt->purchaseToken)
                            ->validatePurchase();

                        foreach ((array) $response as $key => $value) {
                            foreach ((array) $value as $key_inner => $value_inner) {
                                if ($key_inner == "purchaseTimeMillis") {
                                    $plan_status['data']['start_date'] = date("Y-m-d", $value_inner / 1000);
                                }
                            }
                        }

                    } else {

                        $response = $validator->setPackageName($receipt->packageName)
                            ->setProductId($receipt->productId)
                            ->setPurchaseToken($receipt->purchaseToken)
                            ->validateSubscription();                          

                                    // $api_log = new ApiLog();
                                    // $api_log->user_id = 123;
                                    // $api_log->uri = "purchase Plan inner value response ========";
                                    // $api_log->request  = (json_encode($response));
                                    // $api_log->save();

                            foreach ((array) $response as $key => $value) {
                                foreach ((array) $value as $key_inner => $value_inner) {

                                    // $api_log = new ApiLog();
                                    // $api_log->user_id = 123;
                                    // $api_log->uri = "purchase Plan inner key response ========";
                                    // $api_log->request  = (json_encode($key_inner));
                                    // $api_log->save();

                                    // $api_log = new ApiLog();
                                    // $api_log->user_id = 123;
                                    // $api_log->uri = "purchase Plan inner value response ========";
                                    // $api_log->request  = (json_encode($value_inner));
                                    // $api_log->save();


                                if ($key_inner == "startTimeMillis") {
                                    $plan_status['data']['start_date'] = date("Y-m-d", $value_inner / 1000);
                                }
                                if ($key_inner == "expiryTimeMillis") {
                                    $plan_status['data']['end_date'] = date("Y-m-d", $value_inner / 1000);
                                }
                            }
                        }
                    }


                    $plan_status['status'] = true;
                    $plan_status['data']['product_id'] = $receipt->productId;

                } catch (\Exception $e) {
                    // var_dump($e->getMessage());
                    return  $data = ['status' => false, 'message' => $e->getMessage(), 'data' => (object)[]];
                    // example message: Error calling GET ....: (404) Product not found for this application.
                }
            }
            return $plan_status;
        } catch (\Exception $e) {
            return ['status' => false, 'message' => 'An error occurred: ' . $e->getMessage(), 'data' => (object)[]];
        }
    }

    // 5. check free trail
    public function checkFreeTrialExpiry(Request $request)
    {
        $current_date = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');    
        $users = User::where(['is_free' => 1])->where('created_at','<=',$current_date)->get();
        foreach($users as $user){       
            $user->is_premium = 0;
            $user->is_free = 0;
            $user->save();
        }       
    }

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

    /**
     * Record purchase attribution
     * This should be called after successful subscription purchase
     */
    public function recordPurchaseAttribution($user_id, $data)
    {
        
        try {
            $user = User::where('id', $user_id)->first();
            if (!$user) {
                return ['status' => false, 'message' => 'User does not exist.', 'data' => (object)[]];
            }

            // Affiliate from user (users.affiliate_id per migration)
            if (!$user->affiliate_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'No affiliate attribution found.',
                    'data' => (object)[]
                ], 404);
            }

            $affiliate = Affiliate::find($user->affiliate_id);
            if (!$affiliate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Affiliate not found.',
                    'data' => (object)[]
                ], 404);
            }

            // Calculate payout
            $payout = 0;
            if ($affiliate->payout_type == 'percentage') {
                $payout = ($data['amount'] * $affiliate->payout_value) / 100;
            } else {
                $payout = $affiliate->payout_value;
            }

            // Check if revenue tracking already exists for this transaction
            $existingTracking = AffiliateRevenueTracking::where('transaction_id', $data['transaction_id'])
                ->where('affiliate_id', $affiliate->id)
                ->first();

            if (!$existingTracking) {
                $revenueTracking = new AffiliateRevenueTracking();
                $revenueTracking->affiliate_id = $affiliate->id;
                $revenueTracking->user_id = $user->id;
                $revenueTracking->transaction_id = $data['transaction_id'];
                $revenueTracking->subscription_product_id = $data['subscription_product_id'] ?? null;
                $revenueTracking->gross_revenue = $data['amount'];
                $revenueTracking->due_amount = $payout;
                $revenueTracking->paid_amount = 0;
                $revenueTracking->event_type = $data['event_type'];
                $revenueTracking->event_date = Carbon::now();
                $revenueTracking->save();

                // Update subscription payment with affiliate info if model supports it
                $subscriptionPayment = SubscriptionPayment::where('transaction_id', $data['transaction_id'])
                    ->where('user_id', $user->id)
                    ->first();
                if ($subscriptionPayment) {
                    if (\Schema::hasColumn('subscription_payments', 'affiliate_id')) {
                        $subscriptionPayment->affiliate_id = $affiliate->id;
                    }
                    if (\Schema::hasColumn('subscription_payments', 'campaign_code')) {
                        $subscriptionPayment->campaign_code = $user->campaign_code;
                    }
                    $subscriptionPayment->save();
                }
            } else {
                // Update existing tracking
                $existingTracking->event_type = $data['event_type'];
                $existingTracking->event_date = Carbon::now();
                $existingTracking->gross_revenue = $data['amount'];
                $existingTracking->due_amount = $payout;
                $existingTracking->save();
            }

            $this->response['status'] = true;
            $this->response['message'] = 'Purchase attribution recorded successfully.';
            $this->response['data'] = [
                'affiliate_id' => $affiliate->id,
                'payout' => $payout
            ];

            return response()->json($this->response, 200);
        } catch (\Exception $e) {
            $this->response['message'] = 'An error occurred: ' . $e->getMessage();
            return response()->json($this->response, 500);
        }
    }
    
}

