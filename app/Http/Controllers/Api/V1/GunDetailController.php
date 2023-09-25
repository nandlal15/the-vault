<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GunCategory;
use App\Models\GunDetail;
use App\Models\Menufracturer;
use App\Models\FirearmImage;
use JWTAuth;
use Validator;


class GunDetailController extends Controller
{
    /**get category function start */
    public function getCategory()
    {
        try {
            $category = GunCategory::where('status', '1')->get();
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

    /**get Menufracturer function start */
    public function getMenufracturer()
    {
        try {
            $category = Menufracturer::where('status', '1')->get();
            return response()->json([
                'status' => true,
                'message' => "Menufracturer list.",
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
    /**get Menufracturer function end */

    /**gun create function start */
    public function gunDetailCreate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'firearm_name' => 'required',
                'firearm_category_id' => 'required',
                'menufacturer_id' => 'required',
                'model_name' => 'required',
                'serial_number' => 'required',
                'condition' => 'required',
                'firearm_market_value ' => 'nullable',
                'firearm_cost' => 'required'
                
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            } else {

                $userId = JWTAuth::parseToken()->authenticate()->id;
                $gun_details = GunDetail::where('user_id', $userId)->where('firearm_category_id', $request->firearm_category_id)->first();
                if (!$gun_details && $gun_details == null && $gun_details == "") {

                    $gun_details = new GunDetail();

                }

                $gun_details->user_id = $userId;
                $gun_details->firearm_name = $request->firearm_name;
                $gun_details->firearm_category_id = $request->firearm_category_id;
                $gun_details->menufacturer_id = $request->menufacturer_id;
                $gun_details->model_name = $request->model_name;
                $gun_details->serial_number = $request->serial_number;
                $gun_details->firearm_condition = $request->condition;
                $gun_details->firearm_market_value = $request->firearm_market_value;
                $gun_details->firearm_cost = $request->firearm_cost;
                $gun_details->save();
                foreach ($request->image as $images) {
                    // $gun_images = FirearmImage::where('firearm_id',$gun_details->id)->where('user_id',$userId)->first();
                    // if(!$gun_images){
                        $firearm_image = new FirearmImage();
                       
                    // }
                    $firearm_image->firearm_id = $gun_details->id;
                    $firearm_image->user_id = $userId;

                    if (isset($images)) {
                        $image = $images;
                        $random = rand(111111, 999999);
                        $imageName = time() . '.' . $image->extension();
                        $image->move(public_path('public/uploads/firearm_image/'), $imageName);

                    }
                    $firearm_image->image = 'public/uploads/firearm_image/' . $imageName;
                    $firearm_image->save();
                }   
                $gun_details = GunDetail::where('user_id',$userId)->get();
                $gun_details['images'] = FirearmImage::where('user_id', $userId)->select('id', 'image')->get();
                $total_cost_value = $this->countGunValueCost($userId);                
                $gun_details['total_cost_value'] = $total_cost_value;

                return response()->json([
                    'status' => true,
                    'message' => 'Firearms create successful.',
                    'data' => $gun_details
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
    /**gun create function end */

    /** user add guns get function start */
    public function getSaveGuns(Request $request)
    {
        try {
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $guns = GunDetail::where('user_id', $user_id)
                ->where('deleted_at',0)
                ->select('firearms_detail.*') // Select all columns from firearms_detail and the image column from firearm_images
                ->with('firearm_images')
                ->paginate(10);
            $total_cost_value = $this->countGunValueCost($user_id);
            $guns['total_cost_value'] = $total_cost_value;

            return response()->json([
                'status' => true,
                'message' => 'Guns record get successfully',
                'data' => $guns,
            ]);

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
            $validator = Validator::make($request->all(),[
                'gun_id' => 'required',
            ]);
            if($validator->fails()){
                return response()->json([
                    'status'=> false,
                    'message'=> $validator->errors()->first(),
                    'data'=>[]
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $gun_delete = GunDetail::where('user_id', $user_id)->where('id', $request->gun_id)->where('deleted_at',0)->first();
           
            $gun_delete->deleted_at = 1;
            $gun_delete->save();
           
          
            $update_record = GunDetail::where('user_id', $user_id)->where('deleted_at',0)->with('firearm_images')->get();
            return response()->json([
                'status' => true,
                'message' => 'gun record deleted successful.',
                'data' => $update_record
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
    public function viewGun(Request $request){
        try{
            $validator = Validator::make($request->all(),[
                'gun_id'=>'required'
            ]);
            if($validator->fails()){
                return resposne()->json([
                    'status'=> false,
                    'message'=>$validator->errors()->first(),
                    'data'=>[]
                ]);
            }  
            $user_id = JWTAuth::parseToken()->authenticate()->id;                    
            
            $view_gun = GunDetail::where('id',$request->gun_id)->where('user_id',$user_id)->where('deleted_at',0)->with('firearm_images')->first();
           
            if($view_gun){                
                return response()->json([
                    'status'=> true,
                    'message'=>'success',
                    'data'=>$view_gun
                ]);
            }
            else{
                return response()->json([
                        'status'=>false ,
                        'message'=>'Gun id not found.',
                        'data'=> []
                    ]);
            }
            
        
        }catch(\Exception $e){
            return response()->json([
                'status'=> false,
                'message'=> $e->getMessage(),
                'data'=>[]
            ]);
        }
    }
    /** gun detail view user function start */

    /** count user cost and value function start */
    public function countGunValueCost($user_id){
        try{
            // $user_id = JWTAuth::parseToken()->authenticate()->id;
            $gun_value = GunDetail::where('user_id',$user_id)->where('deleted_at',0)->select('firearm_market_value','firearm_cost')->get();
            $firearm_value = [];
            foreach($gun_value as $value){
                $total_value = $value->sum('firearm_market_value');
                $total_cost = $value->sum('firearm_cost');
                // dd($total_cost);
            }
            $firearm_value[]=[
                'user_id'=>$user_id,
                'total_market_value'=>$total_value,
                'total_cost'=>$total_cost,
            ];
            // dd($firearm_value);
            return $firearm_value;
           
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** count user cost and value function start */

     /**gun create function start */
    //  public function gunAccessoriesCreate(Request $request)
    //  {
    //      try {
    //          $validator = Validator::make($request->all(), [
    //              'accessory_name' => 'required',                 
    //              'firearm_category_id' => 'required',
    //              'menufacturer' => 'required',
    //              'model_name' => 'required',                 
    //              'condition' => 'required',
    //              'accessory_value ' => 'nullable',
    //              'accessory_cost' => 'required'
                 
    //          ]);
    //          if ($validator->fails()) {
    //              return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
    //          } else {
 
    //              $userId = JWTAuth::parseToken()->authenticate()->id;
    //              $gun_accessory = GunDetail::where('user_id', $userId)->where('firearm_category_id', $request->firearm_category_id)->first();
    //              if (!$gun_accessory && $gun_accessory == null && $gun_accessory == "") {
 
    //                  $gun_accessory = new GunDetail();
 
    //              }
 
    //              $gun_accessory->user_id = $userId;
    //              $gun_accessory->firearm_id = $request->firearm_name;
    //              $gun_accessory->firearm_category_id = $request->firearm_category_id;
    //              $gun_accessory->menufacturer = $request->menufacturer;
    //              $gun_accessory->model_name = $request->model_name;
    //              $gun_accessory->serial_number = $request->serial_number;
    //              $gun_accessory->firearm_condition = $request->condition;
    //              $gun_accessory->firearm_market_value = $request->firearm_market_value;
    //              $gun_accessory->firearm_cost = $request->firearm_cost;
    //              $gun_accessory->save();
    //              foreach ($request->image as $images) {
    //                  // $gun_images = FirearmImage::where('firearm_id',$gun_details->id)->where('user_id',$userId)->first();
    //                  // if(!$gun_images){
    //                      $firearm_image = new FirearmImage();
                        
    //                  // }
    //                  $firearm_image->firearm_id = $gun_accessory->id;
    //                  $firearm_image->user_id = $userId;
 
    //                  if (isset($images)) {
    //                      $image = $images;
    //                      $random = rand(111111, 999999);
    //                      $imageName = time() . '.' . $image->extension();
    //                      $image->move(public_path('public/uploads/firearm_image/'), $imageName);
 
    //                  }
    //                  $firearm_image->image = 'public/uploads/firearm_image/' . $imageName;
    //                  $firearm_image->save();
    //              }   
    //              $gun_details = GunDetail::where('user_id',$userId)->get();
    //              $gun_details['images'] = FirearmImage::where('user_id', $userId)->select('id', 'image')->get();
    //              $total_cost_value = $this->countGunValueCost($userId);                
    //              $gun_details['total_cost_value'] = $total_cost_value;
 
    //              return response()->json([
    //                  'status' => true,
    //                  'message' => 'Firearms create successful.',
    //                  'data' => $gun_details
    //              ]);
 
    //          }
    //      } catch (\Exception $e) {
    //          return response()->json([
    //              'status' => false,
    //              'message' => $e->getMessage(),
    //              'data' => []
    //          ]);
    //      }
 
    //  }
     /**gun create function end */


     /**firearm delete function start */
     public function firearmDelete($id){
        try{
            $firearmDelete = GunDetail::find($id);
            if($firearmDelete){
                $firearmDelete->deleted_at = 1;

            }
            $firearmDelete->save();
           $gunDetails = GunDetail::where('status',1)->where('deleted_at',0)->get();
            return response()->json([
                'status'=>true,
                'message'=>'Firearm deleted successful.',
                'data'=> $gunDetails
            ]);

        }catch(\Exception $e){
            return response()->json([
                'status'=> false,
                'message'=>$e->getMessage(),
                'data'=> []
            ]);
        }
     }

     /**firearm delete function end */


    



}