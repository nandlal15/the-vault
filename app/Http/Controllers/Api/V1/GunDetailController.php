<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AccessoryDocument;
use App\Models\FirearmDocument;
use App\Models\TransferRequest;
use Illuminate\Http\Request;
use App\Models\GunCategory;
use App\Models\GunDetail;
use App\Models\Menufracturer;
use App\Models\FirearmImage;
use App\Models\FirearmAccessory;
use App\Models\FirearmHistory;
use App\Models\User;
use App\Models\AppSetting;
use App\Models\Condition;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use App\Models\ApiLog;
use App\Models\DetachTransferAccessory;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

use Urvin\Export\Facades\Export;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FirearmExport;
use App\Exports\FirearmAccessoryExport;
use Carbon\Carbon;


class GunDetailController extends Controller
{
    /**get category function start */
    public function getCategory()
    {
        try {
            $category = GunCategory::where('status', '1')->where('deleted_at',0)->get();
            return response()->json([
                'status' => true,
                'message' => "Category list.",
                'data' => $category
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**get category function end */
    
    /**get condition function start */
    public function getCondition()
    {
        try {
            $condition = Condition::where('status', '1')->where('deleted_at',0)->select('id','condition_title')->get();
            return response()->json([
                'status' => true,
                'message' => "Condition list.",
                'data' => $condition
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**get condition function end */

    /**get Manufacturer function start */
    public function getManufacturer()
    {
        try {
            $category = Menufracturer::where('status', '1')->where('deleted_at',0)->get();
            return response()->json([
                'status' => true,
                'message' => "Manufacturers list.",
                'data' => $category
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**get Manufacturer function end */

    /**gun create function start */
    public function firearmsCreate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'firearm_name' => 'required',
                'firearm_category_id' => 'required',
                'menufacturer_id' => 'nullable',
                'model_name' => 'nullable',
                'serial_number' => 'required',
                'condition' => 'nullable',
                'firearm_market_value ' => 'nullable',
                'firearm_cost' => 'nullable',
                'accessory_id' => 'nullable',
                'images' => 'nullable',
                'manufacturer' => 'nullable',
                'firearm_document'=>'nullable|array',
                'id'=>'nullable'

            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            } else {
                $userId = JWTAuth::parseToken()->authenticate()->id;

                // if($userId == 449 || $userId == '449'){
                //     return response()->json([
                //         'status' => false,
                //         'message' => 'Too many requests',
                //         'data' => null
                //     ], 429);
                // }

                
                // $api_log = new ApiLog();
                // $api_log->user_id = $userId;
                // $api_log->uri = "Firearm create request" . Carbon::now('utc');
                // $api_log->request  = json_encode($request->all());
                // $api_log->save();

                \Log::info('create firearm request=====', [$request->all()]);
                if(isset($request->manufacturer) && !empty($request->manufacturer)){
                    $manufacturers = Menufracturer::where('manufacturer_name',$request->manufacturer)->where('deleted_at',0)->first();
                    if($manufacturers){
                        return response()->json([
                            'status'=>false,
                            'message'=>'This manufacturer is already in our database. You can select it from the dropdown menu options of manufacturers.',
                            'data'=>(object)[]
                        ]);
                    }
                    $manu = new Menufracturer();
                    $manu->manufacturer_name = $request->manufacturer;
                    $manu->save();
                    $manufacturer_id = $manu->id;
                }
                else{
                    $manufacturer_id = $request->menufacturer_id;
                }

               
                $user = User::where('id',$userId)->where('status',1)->where('deleted_at',0)->first();             

                $gun_details = GunDetail::where('serial_number', $request->serial_number)
                // ->where('user_id', $userId)
                ->first();


                if (!$gun_details && $gun_details == null && $gun_details == '') {                  


                    if($user->firearm_count <= 10 && $user->firearm_count > 0 && $user->subscription_plan_id == null ){                   
                        // firearm create reduce in user table 
                        $user->firearm_count = $user->firearm_count - 1;
                        $user->save();    

                        //create firearm                      
                        $gun_details = new GunDetail();
                        $gun_details->user_id = $userId;

                    }else if( $user->firearm_count > 0 && ($user->subscription_plan_id == "smallstash" || $user->subscription_plan_id == "smallstashyearly") && $user->is_premium == 1){
                         $user->firearm_count = $user->firearm_count - 1;
                        $user->save();

                        $gun_details = new GunDetail();
                        $gun_details->user_id = $userId;

                    }
                    elseif($user->firearm_count > 0 && ($user->subscription_plan_id == 'upgradevaultplanapp' || $user->subscription_plan_id == 'upgradedmonthlyplan') && $user->is_premium == 1){
                        // firearm create reduce in user table 
                        $user->firearm_count = $user->firearm_count - 1;
                        $user->save();
                      

                        //create firearm
                        $gun_details = new GunDetail();
                        $gun_details->user_id = $userId;

                    }
                    elseif($user->firearm_count > 0 &&    ($user->subscription_plan_id == 'largevaultplanapp' || $user->subscription_plan_id == 'largevaultmonthlyplan') && $user->is_premium == 1) {
                        // firearm create reduce in user table 
                        $user->firearm_count = $user->firearm_count - 1;
                        $user->save();

                        //create firearm
                        $gun_details = new GunDetail();
                        $gun_details->user_id = $userId;
                    }
                    elseif(($user->subscription_plan_id == 'unlimitedvaultplanapp' || $user->subscription_plan_id == 'unlimitedvaultmonthlyplan') && $user->is_premium == 1 ){

                        //create firearm
                        $gun_details = new GunDetail();
                        $gun_details->user_id = $userId;
                    }
                    else{                       
                        return response()->json([
                            'status'=>false,
                            'message'=>'You have exhausted all your firearm spaces limit! Kindly purchase more firearm space from subscription page.',
                            'data'=>(object)[]
                        ]);
                    }
                    // $gun_details = new GunDetail();
                    // $gun_details->user_id = $userId;
                    $gun_details->firearm_name = $request->firearm_name;
                    $gun_details->firearm_category_id = $request->firearm_category_id;
                    $gun_details->manufacturer_id = $manufacturer_id;
                    $gun_details->model_name = $request->model_name;
                    $gun_details->serial_number = $request->serial_number;
                    $gun_details->firearm_condition = $request->condition;
                    $gun_details->firearm_market_value = $request->firearm_market_value;
                    $gun_details->firearm_cost = $request->firearm_cost;
                    $gun_details->save();

                    if ($request->hasFile('images')) {
                        // $images = json_decode($request->images);
                        foreach ($request->images as $images) {
                            $firearm_image = new FirearmImage();

                            $firearm_image->firearm_id = $gun_details->id;
                            $firearm_image->user_id = $userId;

                            if (isset($images)) {
                                $image = $images;
                                $imageName = time() . rand(11,99) . '.' . $image->getClientOriginalExtension();
                                $image->move(public_path('/uploads/firearm_image/'), $imageName);

                            }
                            $firearm_image->image = '/public/uploads/firearm_image/' . $imageName;
                            $firearm_image->save();
                            // dd($firearm_image);
                        }
                    }
                    // Handle firearm documents
                    if ($request->hasFile('firearm_document')) {
                        foreach ($request->firearm_document as $document) {
                            \Log::info('create firearm document path=====', [$document]);
                            $firearm_documents = new FirearmDocument();
                            $firearm_documents->firearm_id = $gun_details->id;

                            $destinationPath = public_path('/uploads/firearm_documents/');
                            if (!file_exists($destinationPath)) {
                                mkdir($destinationPath, 0777, true);
                            }

                            $documentName = time() . rand(11, 99) . '.' . $document->getClientOriginalExtension();
                            $document->move($destinationPath, $documentName);

                            $firearm_documents->document_path = '/public/uploads/firearm_documents/' . $documentName;
                            $firearm_documents->save();
                        }
                    }
                    if (isset($request->accessory_id)) {


                        foreach ($request->accessory_id as $accessory) {

                            $accessory = FirearmAccessory::find($accessory);

                            if ($accessory) {
                                $accessory->firearm_id = $gun_details->id;
                                $accessory->save();
                            }
                        }
                    }


                } else {
                    if (isset($request->serial_number) && !empty($request->serial_number)) {

                        return response()->json([
                            'status' => false,
                            'message' => 'Serial number already exists.'
                        ]);
                    }
                }

                $gun_details = GunDetail::leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                ->select(
                    'firearm_categories.category_name',
                    'firearm_menufracturers.manufacturer_name',
                    'firearms_detail.*',
                )->with('firearm_document')
                ->where('user_id', $userId)->where('serial_number', $request->serial_number)->where('firearms_detail.id',$gun_details->id)->first();

                $gun_details['firearm_images'] = FirearmImage::where('user_id', $userId)->where('firearm_id', $gun_details->id)->select('id', 'image')->get();


                $gun_details['firearm_accessories'] = FirearmAccessory::where('user_id', $userId)->where('firearm_id', $gun_details->id)->with('accessories_menufracturers','accessories_images','accessory_document')->get();
                $gun_details['firearm_id'] = $request->id;

                \Log::info('response of create firearm============',[$gun_details]);
              
                return response()->json([
                    'status' => true,
                    'message' => 'Firearms created successfully.',
                    'data' => $gun_details
                ]);

            }
        } catch (\Exception $e) {
            \Log::error(`Firearm crated api issues ------>`. $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /**gun create function end */

    /**Firearm accessories function start */
    public function firearmAccessories(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'menufacturer_id' => 'nullable',
                'model_name' => 'nullable',
                'condition' => 'nullable',
                'market_value ' => 'nullable',
                'cost' => 'nullable',
                'image[]' => 'nullable',
                'firearm_id' => 'nullable',
                'manufacturer'=>'nullable',
                'accessory_document'=>'nullable|array',
                'id'=>'nullable'

            ]);
            

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            } else {

                if(isset($request->manufacturer) && !empty($request->manufacturer)){
                    $manu = new Menufracturer();
                    $manu->manufacturer_name = $request->manufacturer;
                    $manu->save();
                    $manufacturer_id = $manu->id;
                }
                else{
                    $manufacturer_id = $request->menufacturer_id;
                }

                $userId = JWTAuth::parseToken()->authenticate()->id;

                $accessory_details = new FirearmAccessory();
                if (isset($request->firearm_id)) {
                    $accessory_details->firearm_id = $request->firearm_id ? $request->firearm_id : '';
                }

                $accessory_details->user_id = $userId;
                $accessory_details->name = $request->name;
                $accessory_details->manufacturer_id = $manufacturer_id;
                $accessory_details->model_name = $request->model_name;
                $accessory_details->accessory_condition = $request->condition;
                $accessory_details->market_value = $request->market_value;
                $accessory_details->cost = $request->cost;
                $accessory_details->save();
               

                // Handle firearm documents
                if ($request->hasFile('accessory_document')) {
                    foreach ($request->file('accessory_document') as $document) {
                        $firearm_documents = new AccessoryDocument();
                        $firearm_documents->accessory_id = $accessory_details->id;

                        $destinationPath = public_path('/uploads/accessory_documents/');
                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0777, true);
                        }
                        $documentName = time() . rand(11, 99) . '.' . $document->getClientOriginalExtension();
                        $document->move($destinationPath, $documentName);

                        $firearm_documents->document_path = "/public/uploads/accessory_documents/" . $documentName;
                        $firearm_documents->save();
                    }   
                }    


                if (!empty($request->image)) {

                    foreach ($request->image as $images) {
                        $firearm_image = new FirearmImage();
                        if (isset($request->firearm_id)) {

                            $firearm_image->firearm_id = $request->firearm_id ? $request->firearm_id : '';
                        }
                        $firearm_image->accessory_id = $accessory_details->id;
                        $firearm_image->user_id = $userId;

                        if (isset($images)) {
                            $image = $images;
                            $imageName = time() . rand(11, 99) . '.' . $image->getClientOriginalExtension();
                            $image->move(public_path('/uploads/firearm_image/'), $imageName);
                        }
                        $firearm_image->image = '/public/uploads/firearm_image/' . $imageName;
                        $firearm_image->save();
                    }
                }
                $accessory_details = FirearmAccessory::with('accessories_menufracturers','accessory_document')->where('user_id', $userId)->latest()->first();

                $accessory_details['accessories_images'] = FirearmImage::where('user_id', $userId)->where('accessory_id', $accessory_details->id)->select('id', 'image', 'firearm_id', 'user_id')->get();
                $accessory_details['accessory_id'] = $request->id;

                return response()->json([
                    'status' => true,
                    'message' => 'Firearms accessory created successfully.',
                    'data' => $accessory_details
                ]);

            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**gun accessories function end */

    /** user add guns get function start */
    public function getSaveGuns(Request $request)
    {
     try {
         $validator = Validator::make($request->all(), [
             'search' => 'nullable',
         ]);
         if ($validator->fails()) {
             return response()->json([
                 'status' => false,
                 'message' => $validator->errors()->first(),
                 'data' => (object) [],
             ]);
         }
         $user_id = JWTAuth::parseToken()->authenticate()->id;
       
         if (isset($request->search)) {
             $searchTerm = $request->search;

                 $firearms = GunDetail::where('firearms_detail.deleted_at', 0)
                 ->where('firearms_detail.user_id', $user_id)                   
                 ->with('firearm_images','firearm_document', 'firearm_accessories', 'firearm_accessories.accessories_menufracturers', 'firearm_accessories.accessories_images','firearm_accessories.accessory_document')
                 ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                 ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                 ->select(
                     
                     'firearm_categories.category_name',
                     'firearm_menufracturers.manufacturer_name',
                     'firearms_detail.*'
                 )
                 
                 ->where(function ($query) use ($searchTerm) {
                     $query->where('model_name', 'like', '%' . $searchTerm . '%')
                         ->orWhere('firearm_name', 'like', '%' . $searchTerm . '%')
                         ->orWhere('serial_number', 'like', '%' . $searchTerm . '%')
                         ->orWhere('firearm_categories.category_name', 'like', '%' . $searchTerm . '%'); 
                         // Add this line for searching in the 'firearm_categories' table
                        
                         // ->orWhere('firearm_menufracturers.manufacturer_name', 'like', '%' . $searchTerm . '%'); 
                         // // Add this line for searching in the 'firearm manufacturers' table
                 })
                 ->orderBy('firearms_detail.id', 'desc')
                 ->paginate(10); 

            
             return response()->json([
                 'status' => true,
                 'message' => 'Search all guns',
                 'data' => $firearms,
             ]);
         } else {
             $guns = GunDetail::where('user_id', $user_id)
             ->where('firearms_detail.deleted_at', 0)
             ->with('firearm_images', 'firearm_document', 'firearm_accessories', 'firearm_accessories.accessories_menufracturers', 'firearm_accessories.accessories_images','firearm_accessories.accessory_document')
             ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')   
             ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
             ->select(
                 'firearm_categories.category_name',
                 'firearm_menufracturers.manufacturer_name',
                 'firearms_detail.*',
             )
             ->orderBy('id', 'desc')
             ->paginate(10);

             return response()->json([
                 'status' => true,
                 'message' => 'Guns list',
                 'data' => $guns,
             ]);
         }


     } catch (\Exception $e) {
         return response()->json([
             'status' => false,
             'message' => $e->getMessage(),
             'data' => [],
         ]);
     }
    }
    /** user add guns get function end */

    /** user delete gun functions start */
    public function gunDelete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'firearm_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => []
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $gun_delete = GunDetail::where('user_id', $user_id)->where('id', $request->firearm_id)->where('deleted_at', 0)->first();

            if(!$gun_delete){ 
                return response()->json([
                    'status'=>false,
                    'message'=>"This firearm doesn't exist."]);
            }

            $gun_delete->deleted_at = 1;
            if($request->has('delete_date')){
                $gun_delete->delete_date = $request->delete_date;
            }else{
                $gun_delete->delete_date = Carbon::now('UTC')->format('Y-m-d');
            }
            if($gun_delete->save()){

                $accessories = FirearmAccessory::where('user_id', $user_id)->where('deleted_at', 0)->where('firearm_id', $request->firearm_id)->get();
                if(!empty($accessories)){
                    foreach($accessories as $accessory){
                        $accessory->deleted_at = 1;
                        if($request->has('delete_date')){
                            $accessory->delete_date = $request->delete_date;
                        }else{                            
                            $accessory->delete_date = Carbon::now('UTC')->format('Y-m-d');
                        }
                        $accessory->save();
                    }
                }                       

        
                //count update after transfer firearm 
                $user = User::where('id',$user_id)->where('status',1)->where('deleted_at',0)->first();
               
                if($user->subscription_plan_id == null && $user->firearm_count < 10){
                    $user->firearm_count = $user->firearm_count + 1;                    
                }
                elseif($user->is_premium == 1 && $user->firearm_count < 10 && ($user->subscription_plan_id == "smallstash" || $user->subscription_plan_id == "smallstashyearly")){
                    $user->firearm_count = $user->firearm_count + 1;                    
                }
                elseif($user->is_premium == 1 && $user->firearm_count < 25 && ($user->subscription_plan_id == 'upgradevaultplanapp' || $user->subscription_plan_id == 'upgradedmonthlyplan')){
                    $user->firearm_count = $user->firearm_count + 1;                    
                }
                elseif($user->is_premium == 1 && $user->firearm_count < 75 && ($user->subscription_plan_id == 'largevaultplanapp' || $user->subscription_plan_id == 'largevaultmonthlyplan')){
                    $user->firearm_count = $user->firearm_count + 1;            
                }

                $user->save();
            }
            return response()->json([
                'status' => true,
                'message' => 'Firearm deleted successfully.',
                'data' => $gun_delete
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** user delete gun functions start */

    /** gun detail view user function start */
    public function viewGun(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'firearm_id' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => []
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;

            $view_gun = GunDetail::where('firearms_detail.id', $request->firearm_id)
            ->where('firearms_detail.deleted_at', 0)
            ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
            ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
            ->select(
                'firearm_categories.category_name',
                'firearm_menufracturers.manufacturer_name',
                'firearms_detail.*',
            )
            ->with(['firearm_images', 
                'firearm_accessories' => function($query) use ($request) {
                    $query->whereNotExists(function($subquery) use ($request) {
                        $subquery->select(DB::raw(1))
                            ->from('detach_transfer_accessories')
                            ->whereColumn('detach_transfer_accessories.accessories_id', 'firearm_accessories.id')
                            ->where('detach_transfer_accessories.firearm_id', $request->firearm_id);
                    });
                }, 
                'firearm_accessories.accessories_menufracturers',
                'firearm_accessories.accessories_images',
                'firearm_accessories.accessory_document'
            ])
            ->first();

            if ($view_gun) {
                return response()->json([
                    'status' => true,
                    'message' => 'Firearm successfully fetched.',
                    'data' => $view_gun
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Firearm does not exist.',
                    'data' => []
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** gun detail view user function start */

    /** count user cost and value function start */
    public function countGunValueCost1(Request $request)
    {
        try {
            $user_id = JWTAuth::parseToken()->authenticate()->id;

            $gun_value = GunDetail::where('user_id', $user_id)->where('deleted_at', 0)->select('firearm_market_value', 'firearm_cost')->get();           


            $total_value = 0;
            $total_cost = 0;
            foreach ($gun_value as $value) {
                $total_value += $value->firearm_market_value;
                $total_cost += $value->firearm_cost;
            }
            $firearm_value[] = [
                'user_id' => $user_id,
                // 'total_market_value' => $total_value,
                // 'total_cost' => $total_cost,
                'total_market_value' => $this->nice_number($total_value),
                'total_cost' =>$this->nice_number($total_cost),
            ];
            // dd($firearm_value);

            return response()->json([
                'status' => true,
                'message' => 'Firearm cost and value get successfully.',
                'data' => $firearm_value
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }

    public function countGunValueCost(Request $request)
    {
        try {
            $user_id = JWTAuth::parseToken()->authenticate()->id;

            $gun_value = GunDetail::where('user_id', $user_id)->where('deleted_at', 0)->select('firearm_market_value', 'firearm_cost')->get();

            $accessory_value = FirearmAccessory::where('user_id', $user_id)->where('deleted_at', 0)->select('market_value', 'cost')->get();


            $total_value = 0;
            $total_cost = 0;


            foreach ($gun_value as $value) {
                $total_value += $value->firearm_market_value;
                $total_cost += $value->firearm_cost;
            }
            foreach ($accessory_value as $value) {
                $total_value += $value->market_value;
                $total_cost += $value->cost;
            }
            $firearm_value[] = [
                'user_id' => $user_id,              
                'total_market_value' => $this->nice_number($total_value),
                'total_cost' =>$this->nice_number($total_cost),
            ];
            // dd($firearm_value);

            return response()->json([
                'status' => true,
                'message' => 'Firearm cost and value get successfully.',
                'data' => $firearm_value
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }

    function nice_number($n) {
        // first strip any formatting;
        $n = (0+str_replace(",", "", $n));

        // is this a number?
        if (!is_numeric($n)) return false;

        // now filter it;
        if ($n > 1000000000000) return round(($n/1000000000000), 2).'T';
        elseif ($n > 1000000000) return round(($n/1000000000), 2).'B';
        elseif ($n > 1000000) return round(($n/1000000), 2).'M';
        elseif ($n > 1000) return round(($n/1000), 2).'K';

        return number_format($n);
    }
    /** count user cost and value function end */


    /**firearm transfer function start */
    public function firearmTransferOld(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'transfer_email' => 'required|email',
                'firearm_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }            
            
            $transferUser = User::where('email', $request->transfer_email)->where('status', 1)->where('deleted_at', 0)->first();
            
            if (!$transferUser && $transferUser == null && $transferUser == '') {
                return response()->json([
                    'status' => false,
                    'message' => 'User does not exist.'
                ]);
            } else {

                $user = JWTAuth::parseToken()->authenticate();
                $transfer_id = FirearmHistory::where('transfer_id', $user->id)->where('firearm_id', $request->firearm_id)->first();            

                if ($transfer_id) {
                    return response()->json([
                        'status' => false,
                        'message' => 'You cannot transfer this Firearm.'
                    ]);

                } else {

                    $firearm = GunDetail::where('firearms_detail.user_id', $user->id)
                    ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                    ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                    ->select(
                        'firearm_categories.category_name',
                        'firearm_menufracturers.manufacturer_name',
                        'firearms_detail.*',
                    )
                    ->with('firearm_accessories','firearm_accessories.accessories_menufracturers','firearm_images','firearm_accessories.accessories_images')
                    ->where('firearms_detail.id', $request->firearm_id)
                    ->first();      


                    if($firearm->user_id == $transferUser->id){
                        return response()->json([
                            'status'=>false,
                            'message'=>'You have not transfer self firearm.',
                            'data'=>(object)[]
                        ]);
                    }
                    if ($firearm) {
                        // firearm transfer
                        $firearm->user_id = $transferUser->id;
                        $firearm->is_transfer = 1;
                        
                        if($firearm->save()){ 
                        //count update after transfer firearm                           
                            if($user->is_premium == 1 && $user->firearm_count < 10){
                                $user->firearm_count = $user->firearm_count + 1;                    
                            }
                            elseif($user->is_premium == 1 && $user->firearm_count < 25){
                                $user->firearm_count = $user->firearm_count + 1;                    
            
                            }
                            elseif($user->is_premium == 1 && $user->firearm_count < 75){
                                $user->firearm_count = $user->firearm_count + 1;            
                            }
                            $user->save();
                        }
                        $accessories_id = [];
                        if($firearm->firearm_accessories){
                            foreach($firearm->firearm_accessories as $accessory){
                                $accessories_id[] = $accessory->id;
                            }
                        }

                        \Log::info($accessories_id);

                        // create firearm history
                        $firearm_history = new FirearmHistory();
                        $firearm_history->user_id = $user->id;
                        $firearm_history->transfer_id = $transferUser->id;
                        $firearm_history->firearm_id = $request->firearm_id ? $request->firearm_id : 0;
                        $firearm_history->accessories_id = implode(',',$accessories_id);
                        $firearm_history->transfer_date = date('Y-m-d');
                        $firearm_history->save();                           

                        $message = 'Firearm transfer by' . ' ' . JWTAuth::parseToken()->authenticate()->user_name;                        

                        $firearm->transferer_name = $user;
                     
                      // notification content store  
                        Notification::create([                    
                            'user_id'=>$user->id,
                            'receiver_id' => $transferUser->id,
                            'title' => 'Firearm Transfer',                    
                            'notification_type' => "Firearm Transfer",
                            'description' =>  $message,
                            'data'=> json_encode($firearm),                            
                        ]);
                        
                        $transfer = User::where('email', $request->transfer_email)->where('status', 1)->where('deleted_at', 0)->pluck('id');
                    //   dd($transfer);

                        $value =[
                            'user_id'=>$user->id,
                            'receiver_id'=>$transfer,   
                            'notification_type'=>'firearm transfer',
                            'title'=>'Firearm Transfer',
                            'message'=>$message,                            
                            'gun_id'=>$firearm->id
                        ];  

                        // send notification
                        sendPushNotification($value);

                        $firearm_history->firearm = $firearm;
                        return response()->json([
                            'status' => true,
                            'message' =>  'Firearm sold successfully.',
                            'data' => $firearm_history
                        ]);

                    }
                    else{
                        return response()->json([

                            'status' => false,
                            'message' => 'Firearm not found.',
                            'data' => []
                        ]);
                    }
                }

            }
        } catch (\Exception $e) {
            return response()->json([

                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }

    public function firearmTransfer(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'transfer_email' => 'required|email',
                'firearm_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }

            $transferUser = User::where('email', $request->transfer_email)
                ->where('status', 1)
                ->where('deleted_at', 0)
                ->first();

            if (!$transferUser) {
                return response()->json([
                    'status' => false,
                    'message' => 'User does not exist.',
                ]);
            }

            $user = JWTAuth::parseToken()->authenticate();

            $alreadyTransferred = FirearmHistory::where('transfer_id', $user->id)
                ->where('firearm_id', $request->firearm_id)
                ->exists();

            if ($alreadyTransferred) {
                return response()->json([
                    'status' => false,
                    'message' => 'You cannot transfer this Firearm.',
                ]);
            }

            $firearm = GunDetail::where('firearms_detail.id', $request->firearm_id)
                ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                ->select(
                    'firearm_categories.category_name',
                    'firearm_menufracturers.manufacturer_name',
                    'firearms_detail.*'
                )
                ->with([
                    'firearm_accessories',
                    'firearm_accessories.accessories_menufracturers',
                    'firearm_images',
                    'firearm_accessories.accessories_images',
                ])                
                ->first();                

            if (!$firearm) {
                return response()->json([
                    'status' => false,
                    'message' => 'Firearm not found.',
                    'data' => [],
                ]);
            }

            if ($firearm->user_id == $transferUser->id) {
                return response()->json([
                    'status' => false,
                    'message' => 'You cannot transfer the firearm to yourself.',
                    'data' => (object)[],
                ]);
            }

            // Transfer firearm
            $firearm->user_id = $transferUser->id;
            $firearm->is_transfer = 1;

            if ($firearm->save()) {
                // Update firearm count if premium user
                if ($user->is_premium == 1) {
                    $user->firearm_count = $user->firearm_count + 1;
                    $user->save();
                }

                // Collect accessory IDs
                $accessories_id = $firearm->firearm_accessories->pluck('id')->toArray();                

                // Save firearm history
                $firearm_history = new FirearmHistory();
                $firearm_history->user_id = $user->id;
                $firearm_history->transfer_id = $transferUser->id;
                $firearm_history->firearm_id = $firearm->id;
                $firearm_history->accessories_id = implode(',', $accessories_id);
                $firearm_history->transfer_date = now()->toDateString();
                $firearm_history->save();

                $message = 'Firearm transferred by ' . $user->user_name;

                $firearm->transferer_name = $user;

                // Save notification
                Notification::create([
                    'user_id' => $user->id,
                    'receiver_id' => $transferUser->id,
                    'title' => 'Firearm Transfer',
                    'notification_type' => "Firearm Transfer",
                    'description' => $message,
                    'data' => json_encode($firearm),
                ]);

                // Push Notification
                $notificationData = [
                    'user_id' => $user->id,
                    'receiver_id' => $transferUser->id,
                    'notification_type' => 'firearm transfer',
                    'title' => 'Firearm Transfer',
                    'message' => $message,
                    'gun_id' => $firearm->id,
                ];
                sendPushNotification($notificationData);

                $firearm_history->firearm = $firearm;



                return response()->json([
                    'status' => true,
                    'message' => 'Firearm transferred successfully.',
                    'data' => $firearm_history,
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Unable to transfer firearm.',
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Firearm transfer error: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
                'data' => [],
            ]);
        }
    }

    public function firearmTransferRequest(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'transfer_email' => 'required|email',
                'firearm_id' => 'required',
                'accessories_id'=>'nullable',               
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }            
            
            $transferUser = User::where('email', $request->transfer_email)->where('status', 1)->where('deleted_at', 0)->first();
            
           
            if (!$transferUser && $transferUser == null && $transferUser == '') {
                return response()->json([
                    'status' => false,
                    'message' => 'User does not exist.'
                ]);
            } else {

                $user_id = JWTAuth::parseToken()->authenticate()->id;
                $user = User::where('id',$user_id)->where('status',1)->where('deleted_at',0)->first();         
               
                $api_log = new ApiLog();
                $api_log->user_id = $user_id;
                $api_log->uri = "transfer request";
                $api_log->request  = json_encode($request->all());
                $api_log->save();

                // DB::enableQueryLog();
                $firearm = GunDetail::where('firearms_detail.id', $request->firearm_id)
                ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                ->leftJoin('transfer_requests', 'transfer_requests.firearm_id', '=', 'firearms_detail.id')
                ->select(
                    'firearm_categories.category_name',
                    'firearm_menufracturers.manufacturer_name',
                    'firearms_detail.*',
                    'transfer_requests.transfer_status'
                )
                ->with('firearm_accessories','firearm_accessories.accessories_menufracturers','firearm_images','firearm_accessories.accessories_images')   ->first();                

                $firearmRequest = TransferRequest::where('firearm_id',$request->firearm_id)->where('user_id',$user_id)->where('transfer_status',"pending")->first();               

                if($firearmRequest){
                    return response()->json([
                        'status' => false,
                        'message' =>  'This firearm transfer is in progress. You have already sent a request for this firearm. Wait for a response or try again if the request is denied.',
                        'data' => (object)[]
                    ]); 
                }

                $transfer_request = new TransferRequest();
                $transfer_request->user_id = $user_id;
                $transfer_request->firearm_id = $request->firearm_id;
                $transfer_request->transfer_user_id = $transferUser->id;
                $transfer_request->save();

                $ids = explode(',',$request->accessories_id);
                foreach($ids as $accessory_id){
                    $firearm_accessory = FirearmAccessory::where('firearm_id',$request->firearm_id)->where('id',$accessory_id)->first();
                    if($firearm_accessory){
                        \Log::info('transfer -accessory response====> '. $firearm_accessory);       
                        $firearm_accessory->firearm_id = null;
                        $firearm_accessory->save();
                    }

                }     
                
                // if(!empty($request->accessories_id)){
                //     $detach_accessory = new DetachTransferAccessory();
                //     $detach_accessory->user_id = $user_id;
                //     $detach_accessory->firearm_id = $request->firearm_id;
                //     $detach_accessory->accessories_id = $request->accessories_id;
                //     $detach_accessory->save();  
                // }
                
                $message = $user->user_name . ' sent you a transfer request. Click to view and accept or reject this transfer';      
                $title = "Firearm transfer request";
                $type = "firearm_request";
                
                // notification content store  
                Notification::create([
                    'user_id'=>$user->id,
                    'receiver_id' => $transferUser->id,
                    'title' => $title,                    
                    'notification_type' => $type,
                    'description' =>  $message,
                    'transfer_request' =>"pending",
                    'data'=> json_encode($firearm),                            
                ]);            
          
                $value =[
                    'user_id'=>$user->id,
                    'receiver_id'=>$transferUser->id,   
                    'notification_type'=>$type,
                    'title'=>$title,
                    'message'=>$message,                            
                    'gun_id'=>$request->firearm_id
                ];  

                // send notification
                sendPushNotification($value);

                return response()->json([
                    'status' => true,
                    'message' =>  'Firearm transfer request has sent successfully.',
                    'data' => $firearm
                ]);
            }

        } catch (\Exception $e) {
            \Log::info('transfer -request====> '. $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**firearm transfer function end */

   
    /**firearm transfer status updated */
    public function firearmTransferStatus(Request $request){
        // try{
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $firearmStatus = TransferRequest::where('firearm_id',$request->firearm_id)->where('transfer_user_id',$user_id)->where('transfer_status','pending')->first();
         

            $detachAccessory = DetachTransferAccessory::where('firearm_id',$request->firearm_id)->first();          

            Notification::where('id',$request->notification_id)
            ->update(['transfer_request' => $request->transfer_status]);
            // dd($firearmStatus);
            if($firearmStatus){
                $firearmStatus->transfer_status = $request->transfer_status;
                $firearmStatus->save();
                
                $accepterName = User::where('id',$user_id)->first();
                $user = User::where('id',$firearmStatus->user_id)->pluck('id');

                if($request->transfer_status == 'accepted'){    

                    // if(!empty($detachAccessory)){
                    //     $detach_accessories = $this->accessoryDetachFirearm($detachAccessory);                
                    // }              
                    $transferData = $this->transferFirearm( $firearmStatus);
                    
                    $message = 'Firearm transfer accepted by' . ' ' . $accepterName->user_name;                        
                   
                 
                  // notification content store  
                    Notification::create([                    
                        'user_id'=>$user_id,
                        'receiver_id' => $firearmStatus->user_id,
                        'title' => 'Firearm Transfer Accept',                    
                        'notification_type' => "firearm_transfer_accept",
                        'description' =>  $message,
                                             
                    ]);                      
                
                    $value =[
                        'user_id'=>$user_id,
                        'receiver_id'=> $user,   
                        'notification_type'=>'firearm_transfer_accept',
                        'title'=>'Firearm Transfer Accept',
                        'message'=>$message,                            
                        'gun_id'=>$request->firearm_id
                    ];  

                   // send notification
                    sendPushNotification($value);
                    // dd($transferData['data']);
                   
                    $firearmStatus->transferData = $transferData;
                    return response()->json([
                        'status'=>true,
                        'message'=>'Firearm accepted successful.',
                        'data'=>$firearmStatus
                    ]);
                }else{
                    if( $detachAccessory){
                        $detachAccessory->delete();
                    }

                    
                    $message ='Firearm transfer rejected by' . ' ' . $accepterName->user_name;  
                    
                    // notification content store  
                    Notification::create([                    
                        'user_id'=>$user_id,
                        'receiver_id' => $firearmStatus->user_id,
                        'title' => 'Firearm Transfer Rejected',                    
                        'notification_type' => "firearm_transfer_reject",
                        'description' =>  $message,
                                             
                    ]);                      
                
                    $value =[
                        'user_id'=>$user_id,
                        'receiver_id'=> $user,   
                        'notification_type'=>'firearm_transfer_reject',
                        'title'=>'Firearm Transfer Rejected',
                        'message'=>$message,                            
                        // 'gun_id'=>$request->firearm_id
                    ];  

                   // send notification
                    sendPushNotification($value);


                    return response()->json([
                        'status'=>true,
                        'message'=>'Firearm rejected successful.',
                        'data'=>$firearmStatus
                    ]);
                }
            }

        // }catch(\Exception $e){
        //     \Log::error('Firearm transfer request status update api errors :- ' .  $e->getMessage());
        //     return response()->json([
        //         'status'=>false,
        //         'message'=>'',
        //         'data'=>(object)[]

        //     ]);
        // }
    }

    /** accessory detach from firearm function */
    public function accessoryDetachFirearm($data){
        try{            
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $ids = explode(',',$data->accessories_id);

            foreach($ids as $accessory_id){
                $firearm_accessory = FirearmAccessory::where('firearm_id',$data->firearm_id)->where('id',$accessory_id)->first();            
                $firearm_accessory->firearm_id = null;
                $firearm_accessory->save();
            }            
           
            return response()->json([
                'status'=>true,
                'message'=>'Accessory detached from firearm.',
                'data'=>(object)[]
            ]);

        }catch(\Exception $e){
            return response()->json([
                'status'=>false,
                'message'=>$e->getMessage(),
                'data'=>(object)[]
            ]);

        }
    }
    /** accessory detach from firearm function */

    
    public function transferFirearm($data)
    {
        try {         
            
            $transferUser = User::where('id', $data->transfer_user_id)->where('status', 1)->where('deleted_at', 0)->first();         
            if (!$transferUser && $transferUser == null && $transferUser == '') {
                return response()->json([
                    'status' => false,
                    'message' => 'User does not exist.'
                ]);
            } else {
               
                $transfer_id = FirearmHistory::where('transfer_id', $data->transfer_user_id)->where('firearm_id', $data->firearm_id)->first();            

                if ($transfer_id) {
                    return response()->json([
                        'status' => false,
                        'message' => 'You cannot transfer this Firearm.'
                    ]);

                } else {

                    $firearm = GunDetail::where('firearms_detail.user_id', $data->user_id)
                    ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                    ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                    ->select(
                        'firearm_categories.category_name',
                        'firearm_menufracturers.manufacturer_name',
                        'firearms_detail.*',
                    )
                    ->with('firearm_accessories','firearm_accessories.accessories_menufracturers','firearm_images','firearm_accessories.accessories_images')
                    ->where('firearms_detail.id', $data->firearm_id)
                    ->first();

                    // $api_log = new ApiLog();
                    // $api_log->user_id = $data->transfer_user_id;
                    // $api_log->uri = "transfer response";
                    // $api_log->request  = json_encode($firearm);
                    // $api_log->save();


                    if($firearm->user_id == $transferUser->id){
                        return response()->json([
                            'status'=>false,
                            'message'=>'You have not transfer self firearm.',
                            'data'=>(object)[]
                        ]);
                    }

                    $user = User::where('id',$data->user_id)->where('status',1)->where('deleted_at',0)->first();  
                    if ($firearm) {
                        // firearm transfer
                        $firearm->user_id = $transferUser->id;
                        $firearm->is_transfer = 1;
                        
                        if($firearm->save()){ 
                        //count update after transfer firearm                           
                            if ($user->is_premium == 1) {
                                $user->firearm_count = $user->firearm_count + 1;
                                $user->save();
                            }

                            $accessories = FirearmAccessory::where('firearm_id',$firearm->id)->where('user_id',$data->user_id)->get();
                            foreach($accessories as $accessory){
                                $accessory->user_id = $transferUser->id;
                                $accessory->save();
                            }                            
                        }

                        $accessories_id = $firearm->firearm_accessories->pluck('id')->toArray(); 

                        // create firearm history
                        $firearm_history = new FirearmHistory();
                        $firearm_history->user_id = $data->user_id;
                        $firearm_history->transfer_id = $transferUser->id;
                        $firearm_history->firearm_id = $data->firearm_id ? $data->firearm_id : 0;
                        $firearm_history->accessories_id = implode(',', $accessories_id);
                        $firearm_history->transfer_date = Carbon::now('UTC')->format('Y-m-d');
                        $firearm_history->save();         
                        $firearm->transferer_name = $user;                      
                        $firearm->transferer_name = $user->user_name;
                        $firearm_history->firearm = $firearm;

                        return $firearm_history;                       

                    }
                    else{                  

                        return response()->json([

                            'status' => false,
                            'message' => 'Firearm does not exist.',
                            'data' => []
                        ]);
                    }
                }

            }
        } catch (\Exception $e) {
            \Log::info('transfer -request-status update-transfer data====> '. $e->getMessage());
            return response()->json([

                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**firearm transfer status updated */


    /**  firearm deleted revert function start  */
    public function firearmDeletedRevert(Request $request)
    {
        try {
            // dd($request);
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $user = User::where('id',$user_id)->where('status',1)->where('deleted_at',0)->first();
            if($user->firearm_count < 10 && $user->firearm_count > 0 && $user->subscription_plan_id == null ){                   
                // firearm create reduce in user table 
                $user->firearm_count = $user->firearm_count - 1;
                $user->save();    

                //create firearm                      
                $gun_details = new GunDetail();
                $gun_details->user_id = $user_id;

            }else if( $user->firearm_count > 0 && ($user->subscription_plan_id == "smallstash" || $user->subscription_plan_id == "smallstashyearly") && $user->is_premium == 1){
                 $user->firearm_count = $user->firearm_count - 1;
                $user->save();

                $gun_details = new GunDetail();
                $gun_details->user_id = $user_id;

            }
            elseif($user->firearm_count > 0 && ($user->subscription_plan_id == 'upgradevaultplanapp' || $user->subscription_plan_id == 'upgradedmonthlyplan') && $user->is_premium == 1){
                // firearm create reduce in user table 
                $user->firearm_count = $user->firearm_count - 1;
                $user->save();
              

                //create firearm
                $gun_details = new GunDetail();
                $gun_details->user_id = $user_id;

            }
            elseif($user->firearm_count > 0 &&    ($user->subscription_plan_id == 'largevaultplanapp' || $user->subscription_plan_id == 'largevaultmonthlyplan') && $user->is_premium == 1) {
                // firearm create reduce in user table 
                $user->firearm_count = $user->firearm_count - 1;
                $user->save();

                //create firearm
                $gun_details = new GunDetail();
                $gun_details->user_id = $user_id;
            }
            elseif(($user->subscription_plan_id == 'unlimitedvaultplanapp' || $user->subscription_plan_id == 'unlimitedvaultmonthlyplan') && $user->is_premium == 1 ){

                //create firearm
                $gun_details = new GunDetail();
                $gun_details->user_id = $user_id;
            }
            else{                       
                return response()->json([
                    'status'=>false,
                    'message'=>'You have exhausted all your firearm spaces limit! Kindly purchase more firearm space from subscription page.',
                    'data'=>(object)[]
                ]);
            }

            $firearm = GunDetail::where('user_id', $user_id)
            ->with('firearm_images', 'firearm_accessories', 'firearm_accessories.accessories_images', 'firearm_accessories.accessories_menufracturers')
            ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
            ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
            ->select(
                'firearm_categories.category_name',
                'firearm_menufracturers.manufacturer_name',
                'firearms_detail.*',
            )
            ->where('firearms_detail.id', $request->firearm_id)->first();
            

            $firearm->deleted_at = 0;
            $firearm->delete_date = null;
            $firearm->save();

            $accessory = FirearmAccessory::where('firearm_id', $request->firearm_id)->where('user_id', $user_id)->get();
            if (!empty($accessory)) {

                foreach ($accessory as $accessories) {
                    $accessories->deleted_at = 0;
                    $accessories->save();
                }
                $firearm['firearm_accessories'] = $accessory;
            }

            return response()->json([
                'status' => true,
                'message' => 'Firearm get successfully.',
                'data' => $firearm,
            ]);


        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        } 
    }
    /**  firearm deleted revert function end  */


    /** firearm history function start */
    public function getFirearmHistoryNew(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:delete,transfer'
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }

            $user = JWTAuth::parseToken()->authenticate();

            if ($request->type == "delete") {
                $firearm_history = GunDetail::where('firearms_detail.user_id', $user->id)
                ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                ->select('firearm_menufracturers.manufacturer_name', 'firearms_detail.*')
                ->with('firearm_accessories','firearm_images','firearm_accessories.accessories_images','firearm_accessories.accessories_menufracturers')
                ->where('firearms_detail.deleted_at', 1)              
                ->orderBy('id','desc')
                ->paginate(10);
                $message = 'deleted firearm list.';

            } else {
                $firearm_history = FirearmHistory::where('firearm_histories.user_id', $user->id)
                ->with('user_transper','transfer_firearm','transfer_firearm.firearm_categories','transfer_firearm.firearm_manufacturers','transfer_firearm.firearm_images','transfer_firearm.firearm_accessories','transfer_firearm.firearm_accessories.accessories_images','transfer_firearm.firearm_accessories.accessories_menufracturers')
                ->orderBy('id','desc')          
                ->paginate(10);
                $message = 'Transfer firearm list.';
            }

            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => $firearm_history,
            ]);


        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }

    public function getFirearmHistory(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:delete,transfer'
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }

            $user = JWTAuth::parseToken()->authenticate();

            if ($request->type == "delete") {

                $firearm_history = GunDetail::where('firearms_detail.user_id', $user->id)
                ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                ->select('firearm_menufracturers.manufacturer_name', 'firearms_detail.*')->with('deleted_firearm_accessories','firearm_images','deleted_firearm_accessories.accessories_images','deleted_firearm_accessories.accessories_menufracturers')->where('firearms_detail.deleted_at', 1)
                ->orderBy('id','desc')
                ->paginate(10);
                $message = 'deleted firearm list.';

            } else {
                $firearm_history = FirearmHistory::where('firearm_histories.user_id', $user->id)
                ->with('user_transper','transfer_firearm','transfer_firearm.firearm_categories','transfer_firearm.firearm_manufacturers','transfer_firearm.firearm_images','transfer_firearm.firearm_accessories','transfer_firearm.firearm_accessories.accessories_images','transfer_firearm.firearm_accessories.accessories_menufracturers')
                ->orderBy('id','desc')          
                ->paginate(10);
                $message = 'Transfer firearm list.';
            }

            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => $firearm_history,
            ]);


        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**firearm history function end */


    /** firearm filter function start */
    public function firearmFilter(Request $request)
    {
        try { //manufacturer_name

            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $query = GunDetail::where('firearms_detail.status', 1)
            ->where('firearms_detail.deleted_at', 0)
            ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
            ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
            ->select(
                'firearm_categories.category_name',
                'firearm_menufracturers.manufacturer_name',
                'firearms_detail.*',
            )
            ->where('firearms_detail.user_id', $user_id)->with('firearm_images', 'firearm_accessories', 'firearm_accessories.accessories_menufracturers', 'firearm_accessories.accessories_images', );
            if ($request->category_id) {
                $query->where('firearm_category_id', $request->category_id);
            }
            if ($request->manufacturer_id) {
                $query->where('firearms_detail.manufacturer_id', $request->manufacturer_id);
            }
            if ($request->model_name) {
                $query->where('firearms_detail.model_name', $request->model_name);
            }
            if ($request->condition) {
                $query->where('firearm_condition', $request->condition);
            }
            
             if ($request->serial_number) {
                $query->where('serial_number', $request->serial_number);
            }
            if ($request->market_value) {
                if ($request->market_value_status == 1) {

                    $query->where('firearm_market_value', '>=', $request->market_value);
                } else {

                    $query->where('firearm_market_value', '<=', $request->market_value);
                }

            }
            if (isset($request->firearm_cost)) {
                if ($request->cost_status == 1) {
                    // dd($request->firearm_cost);
                    $query->where('firearm_cost', '>=', $request->firearm_cost);
                } else {
                    // dd('hello');
                    $query->where('firearm_cost', '<=', $request->firearm_cost);
                }
            }

            $filters_firearm = $query->orderBy('id', 'desc')->get();

            // dd($filters_firearm);
            return response()->json([
                'status' => true,
                'message' => 'Firearm filtered list.',
                'data' => $filters_firearm
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** firearm filter function end */


    /** lookup value function start*/
    public function lookupValue()
    {
        try {

            // $lookup_value = 'https://www.guns.com/firearms';
            $lookup_value = AppSetting::select('id', 'lookup_url')->first();
            return response()->json([
                'status' => true,
                'message' => 'Look up value URL.',
                'data' => $lookup_value
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /** lookup value function start*/

    /** firearms edit function start */
    public function firearmUpdate(Request $request)
    {
        try 
        {
            $userId = JWTAuth::parseToken()->authenticate()->id;
            $validator = Validator::make($request->all(), [
                'firearm_name' => 'required',
                'firearm_category_id' => 'required',
                'menufacturer_id' => 'nullable',
                'model_name' => 'nullable',
                'serial_number' => 'nullable|unique:firearms_detail,serial_number,' . $request->firearm_id . ',id,deleted_at,0',
                'condition' => 'nullable',
                'firearm_market_value' => 'nullable',
                'firearm_cost' => 'nullable',
                'images.*' => 'nullable|mimes:jpeg,png,jpg,gif',
                'firearm_id' => 'required',
                'firearm_document' => 'nullable|array',
                // 'firearm_document_id'=>'nullable|array'
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            } else {                 
                $gun_details =GunDetail::where('firearms_detail.user_id', $userId)->where('firearms_detail.id', $request->firearm_id)->first();

                if ($gun_details) {
                    $gun_details->firearm_name = $request->firearm_name;
                    $gun_details->firearm_category_id =  $request->firearm_category_id??NUll;
                    $gun_details->manufacturer_id = $request->menufacturer_id??NUll;
                    $gun_details->model_name = $request->model_name;
                    $gun_details->serial_number = $request->serial_number;
                    $gun_details->firearm_condition = $request->condition;
                    $gun_details->firearm_market_value =  $request->firearm_market_value;
                    $gun_details->firearm_cost =  $request->firearm_cost;
                    $gun_details->save();
                   
                    if ($request->hasFile('images')) {

                        $firearmsImages = FirearmImage::where('user_id', $userId)
                        ->where('firearm_id', $gun_details->id)
                        ->get();
                        foreach ($firearmsImages as $image) {
                            $image->delete();
                        }

                        foreach ($request->images as $images) {
                            $firearm_image = new FirearmImage();
                            $firearm_image->firearm_id = $gun_details->id;
                            $firearm_image->user_id = $userId;

                            if (isset($images)) {
                                $image = $images;
                                $imageName = time() . rand(11, 99) . '.' . $image->getClientOriginalExtension();
                                $image->move(public_path('/uploads/firearm_image/'), $imageName);
                            }
                            $firearm_image->image = '/public/uploads/firearm_image/' . $imageName;
                            $firearm_image->save();
                        }
                    }

                    if ($request->hasFile('firearm_document')) {    
                        
                        
                        $firearms_document = FirearmDocument::where('firearm_id',$request->firearm_id)->get();
                        foreach($firearms_document as $firearmDocument){
                            if ($firearmDocument) {
                                if (file_exists(url($firearmDocument->document_path))) {
                                   unlink(url($firearmDocument->document_path));
                                }
                                $firearmDocument->delete();
                            }
                        }
                        

                        foreach ($request->firearm_document as $firearm_document) {                                                          
                            $destinationPath = '/uploads/firearm_documents/';
                            if (!file_exists(public_path($destinationPath))) {
                                mkdir(public_path($destinationPath), 0777, true);
                            }
                            
                            // Create new FirearmDocument instance
                            $firearms_document = new FirearmDocument();
                            $firearms_document->firearm_id = $request->firearm_id;                              
                            
                            $image = $firearm_document;
                            $imageName = time() . rand(11,99) . '.' . $image->getClientOriginalExtension();                               
                            $image->move(public_path('/uploads/firearm_documents/'), $imageName);    
                    
                            // Assign the path correctly
                            $firearms_document->document_path = '/public/uploads/firearm_documents/' . $imageName;
                            $firearms_document->save();
                        }
                    }
                    
                
                    $gun_details = GunDetail::where('firearms_detail.user_id', $userId)
                    ->where('firearms_detail.id',$request->firearm_id)
                    ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                    ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                    ->select(
                        'firearm_categories.category_name',
                        'firearm_menufracturers.manufacturer_name',
                        'firearms_detail.*',
                    )
                    ->with('firearm_images')->first();
                    
                    $gun_details->load('firearm_document');
          
                    return response()->json([
                        'status' => true,
                        'message' => 'Firearms updated successfully.',
                        'data' => $gun_details
                    ]);
                } else {
                    return response()->json(['status' => false, 'message' => 'Firearm not found.']);
                }
            }
        } catch (\Exception $e) {

            
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /**firearms edit function end */

    /**Firearm accessories function start */
    public function accessoryUpdate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'menufacturer_id' => 'nullable',
                'model_name' => 'nullable',
                'condition' => 'nullable',
                'market_value' => 'nullable',
                'cost' => 'nullable',
                'images' => 'nullable',
                'accessory_id' => 'required',
                'firearm_id' => 'nullable',
                // 'accessory_document_id' => 'nullable|array',
                'accessory_document' => 'nullable',
               
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            } else {
                $userId = JWTAuth::parseToken()->authenticate()->id;
                $accessory_details = FirearmAccessory::where('user_id', $userId)->where('id', $request->accessory_id)->with('accessories_menufracturers')->first();

                if ($accessory_details) {
                    if($request->firearm_id){
                        $accessory_details->firearm_id = $request->firearm_id;
                    }
                    $accessory_details->name = $request->name;
                    $accessory_details->manufacturer_id = (integer) $request->menufacturer_id;
                    $accessory_details->model_name = $request->model_name;
                    $accessory_details->accessory_condition = $request->condition;
                    $accessory_details->market_value = (float) $request->market_value;
                    $accessory_details->cost = (float) $request->cost;
                    $accessory_details->save();

                    if ($request->hasFile('images')) {

                        $firearmsImages = FirearmImage::where('user_id', $userId)
                        ->where('accessory_id', $accessory_details->id)
                        ->get();
                        foreach ($firearmsImages as $image) {
                            $image->delete();
                        }

                        foreach ($request->images as $images) {
                            $firearm_image = new FirearmImage();
                            $firearm_image->accessory_id = $accessory_details->id;
                            $firearm_image->user_id = $userId;

                            if (isset($images)) {
                                $image = $images;
                                $imageName = time() . rand(11,99) . '.' . $image->getClientOriginalExtension();
                                $image->move(public_path('/uploads/firearm_image/'), $imageName);
                            }
                            $firearm_image->image = '/public/uploads/firearm_image/' . $imageName;
                            $firearm_image->save();
                        }

                    }                               


                    if ($request->hasFile('accessory_document')) { 
                        
                        $accessory_documents = AccessoryDocument::where('accessory_id',$request->accessory_id)->get();
                        foreach($accessory_documents as $accessoriesDocument){
                            if ($accessoriesDocument) {
                                if (file_exists(url($accessoriesDocument->document_path))) {
                                   unlink(url($accessoriesDocument->document_path));
                                }
                                $accessoriesDocument->delete();
                            }
                        }

                        foreach ($request->accessory_document as $accessory_document) {                                                          
                            $destinationPath = '/uploads/accessory_documents/';
                            if (!file_exists(public_path($destinationPath))) {
                                mkdir(public_path($destinationPath), 0777, true);
                            }
                            
                            // Create new AccessoryDocument instance
                            $accessories_document = new AccessoryDocument();
                            $accessories_document->accessory_id = $request->accessory_id;                              
                            
                            $image = $accessory_document;
                            $imageName = time() . rand(11,99) . '.' . $image->getClientOriginalExtension();                               
                            $image->move(public_path('/uploads/accessory_documents/'), $imageName);    
                    
                            // Assign the path correctly
                            $accessories_document->document_path = '/public/uploads/accessory_documents/' . $imageName;
                            $accessories_document->save();
                        }
                    }                    

                    $accessory_detail = FirearmAccessory::where('user_id', $userId)->where('id',$request->accessory_id)->with('accessories_menufracturers','accessory_document')->first();

                    $accessory_detail['accessories_images'] = FirearmImage::where('user_id', $userId)->where('accessory_id', $accessory_details->id)->select('id', 'image', 'firearm_id', )->get();

                    return response()->json([
                        'status' => true,
                        'message' => 'Firearms accessory updated successfully.',
                        'data' => $accessory_detail
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Firearms accessory not found.',
                        'data' => []
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /**gun accessories function end */


    /** user delete accessory functions start */
    public function accessoryDelete(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'accessory_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => []
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $accessory_delete = FirearmAccessory::where('user_id', $user_id)->where('id', $request->accessory_id)->where('deleted_at', 0)->first();
                // dd($accessory_delete);
            if ($accessory_delete != null && $accessory_delete != '') {
                    // dd('hello');
                $accessory_delete->deleted_at = 1;
                if($request->has('delete_date')){
                    $accessory_delete->delete_date = $request->delete_date;
                }else{                            
                    $accessory_delete->delete_date = Carbon::now('UTC')->format('Y-m-d');
                }
                $accessory_delete->save();

                    // $api_log = new ApiLog();
                    // $api_log->user_id = $user_id;
                    // $api_log->uri = "accessory delete response";
                    // $api_log->request  = json_encode($accessory_delete);
                    // $api_log->save();

                // $accessory_delete['accessory_images'] = firearmImage::where('user_id',$user_id)->where('accessory_id',$request->accessory_id)->get();               

                return response()->json([
                    'status' => true,
                    'message' => 'Accessory deleted successfully.',
                    'data' => $accessory_delete
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Accessory not found.',
                    'data' => (object) []
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** user delete accessory functions end */

    /** firearm export data function start */
    public function exportData(Request $request)
    {
        try {             
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            if(!isset($request->id)){
                $firearmId = GunDetail::where('status',1)->where('user_id',$user_id)->where('deleted_at',0)->pluck('id');
            }
            else{
                $firearmId = explode(',', $request->input('id', ''));               
                if (empty($firearmId)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'No records selected for export.',
                    ]);
                }
            }          

            $export = new FirearmExport($firearmId);         

            // Generate and store the export file
            $fileName = 'firearm_' . time() . '.xlsx';
            
            Excel::store($export, 'uploads/excel-data/' . $fileName, 'real_public');            

            $download_url = asset('uploads/excel-data/'.$fileName) ; 

            return response()->json([
                'status' => true,
                'message' => '',
                'data' =>  $download_url ,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
    /** firearm export data function end */  

     /** accessory export data function start */
     public function accessoryExportData(Request $request)
     {
        //  try {     
 
             $accessoryId = (int) $request->id;
             $export = new FirearmAccessoryExport($accessoryId);
 
                 // Generate and store the export file
             $fileName = 'accessory_' . time() . '-' . $accessoryId . '.xlsx';
             Excel::store($export, 'uploads/excel-data/' . $fileName, 'real_public');            
 
             $download_url = asset('uploads/excel-data/'.$fileName) ; 
 
             return response()->json([
                 'status' => true,
                 'message' => '',
                 'data' =>  $download_url ,
             ]);
 
        //  } catch (\Exception $e) {
        //      return response()->json([
        //          'status' => false,
        //          'message' => $e->getMessage(),
        //      ]);
        //  }
     }
     /** accessory export data function end */
    
    public function manufacturerCreate(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'manufacturer'=> 'required|max:50',
            ]);
            if ($validator->fails()) {  
                return response()->json([
                    'status'=> false,
                    'message'=> $validator->errors()->first(),
                    'data'=> (object)[]
               
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $manufacturers = Menufracturer::where('manufacturer_name',$request->manufacturer)->where('deleted_at',0)->first();
            if($manufacturers){
                return response()->json([
                    'status'=>false,
                    'message'=>'This manufacturer is already in our database. You can select it from the dropdown menu options of manufacturers.',
                    'data'=>(object)[]
                ]);
            }

            $manufacturer = new Menufracturer();
            // $manufacturer->user_id = $user_id;
            $manufacturer->manufacturer_name = $request->input('manufacturer');
            $manufacturer->save();
            return response()->json([
                'status'=> true,
                'message'=> 'Manufacturer created successfully.',
                'data'=> $manufacturer
                ]);

        }
        catch(\Exception $e){
            \Log::error('Manufacturer error ====='. $e->getMessage());
            return response()->json([
                'status'=> false,
                'message'=> $e->getMessage(),
                ]);
        }
    }

    public function transferData(Request $request){
        try{
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $firearm_history = transferRequest::where('user_id',$user_id)
            // ->orWhere('transfer_user_id',$user_id)
            ->where('transfer_status','accepted')
            ->get();
            return response()->json([
                'status'=> true,
                'message'=> 'Success',
                'data'=>$firearm_history
            ]);

        }catch(\Exception $e){
            \Log::error(''. $e->getMessage());
            return response()->json([
                'status'=> false,
                'message'=> $e->getMessage(),
                'data'=>(object)[]
            ]);
        }        

    }


     


   



    

}
