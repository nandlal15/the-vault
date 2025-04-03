<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FirearmAccessory;
use App\Models\User;
use App\Models\GunDetail;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AccessoryController extends Controller
{
    /** accessory attach with firearm function */
    public function accessoryAttachFirearm(Request $request){
        $validator = Validator::make($request->all(),[
            'accessory_id'=>'required',
            'firearm_id'=>'required'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'message'=>$validator->errors()->first(),
                'data'=>(object)[]
            ]);
        }
        $user_id = JWTAuth::parseToken()->authenticate()->id;
        $firearm_accessory = FirearmAccessory::where('user_id')->where('id',$request->accessory_id)->first();
        $firearm_accessory->firearm_id = $request->firearm_id;
        $firearm_accessory->save();

        // foreach($request->accessories_id as $accessory_id){
        //     $firearm_accessory = FirearmAccessory::where('user_id')->where('id',$accessory_id)->first();
        //     $firearm_accessory->firearm_id = $request->firearm_id;
        //     $firearm_accessory->save();
        // }
        
        $firearm = GunDetail::where('id',$request->firearm_id)->with('firearm_accessories')->where('user_id',$user_id)->first();
        return response()->json([
            'status'=>true,
            'message'=>'Accessory attached to firearm.',    
            'data'=>$firearm
        ]);
    }
    /** accessory attach with firearm function */

    /** accessory detach from firearm function */
    public function accessoryDetachFirearm(Request $request){
        try{
            $validator = Validator::make($request->all(),[
                'accessories_id'=>'required|array',
                'firearm_id'=>'required'
            ]);
            if($validator->fails()){
                return response()->json([
                    'status'=>false,
                    'message'=>$validator->errors()->first(),
                    'data'=>(object)[]
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            foreach($request->accessories_id as $accessory_id){
                $firearm_accessory = FirearmAccessory::where('firearm_id',$request->firearm_id)->where('id',$accessory_id)->first();
                $firearm_accessory->firearm_id = null;
                $firearm_accessory->save();
            }
            
            $firearm = GunDetail::where('id',$request->firearm_id)->with('firearm_accessories')->where('user_id',$user_id)->first();
            return response()->json([
                'status'=>true,
                'message'=>'Accessory detached from firearm.',
                'data'=>$firearm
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

    /**
     * Summary of unSignedAccessoryList
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function unSignedAccessoryList(Request $request){
        try{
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

                $firearms = FirearmAccessory::whereNull('firearm_accessories.firearm_id')
                ->where('firearm_accessories.user_id', $user_id)                   
                ->with( 'accessory_document', 'accessories_menufracturers', 'accessories_images')        
                
                ->where(function ($query) use ($searchTerm) {
                    $query->where('model_name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name', 'like', '%' . $searchTerm . '%');                          
                })
                ->orderBy('firearm_accessories.id', 'desc')
                ->paginate(10);
               
                return response()->json([
                    'status' => true,
                    'message' => 'Firearm accessory fetched successfully.',
                    'data' => $firearms,
                ]);
            } else {
                
                $guns = FirearmAccessory::whereNull('firearm_accessories.firearm_id')
                ->where('firearm_accessories.user_id', $user_id)                   
                ->with( 'accessory_document', 'accessories_menufracturers', 'accessories_images') 
                ->orderBy('firearm_accessories.id', 'desc')
                ->paginate(10);

                return response()->json([
                    'status' => true,
                    'message' => 'Firearm accessory fetched successfully.',
                    'data' => $guns,
                ]);
            }

          
        }catch(\Exception $e){
            return response()->json([
                'status'=>false,
                'message'=>$e->getMessage(),
                'data'=>(object)[]
            ]);
        }
    }

    /**accessory list for selection in add firearm */
    public function accessoryList(Request $request){
        try{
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
            $query = FirearmAccessory::whereNull('firearm_accessories.firearm_id')
            ->where('firearm_accessories.user_id', $user_id);        
            if (isset($request->search)) {
                $searchTerm = $request->search;                    
                $query->where(function ($query) use ($searchTerm) {
                    $query->where('model_name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name', 'like', '%' . $searchTerm . '%');                          
                });
            }            
               
            $accessory =$query->select('firearm_accessories.id','firearm_accessories.manufacturer_id','firearm_accessories.name','firearm_accessories.accessory_condition')->with('accessories_menufracturers','accessories_images')->orderBy('firearm_accessories.id', 'desc')
            ->paginate(10);
           
            return response()->json([
                'status' => true,
                'message' => 'Firearm accessory fetched successfully.',
                'data' => $accessory,
            ]);       

        }catch(\Exception $e){
            return response()->json([
                'status'=>false,
                'message'=>$e->getMessage(),
                'data'=>(object)[]
            ]);
        }
    }
    /**accessory list for selection in add firearm */




}
