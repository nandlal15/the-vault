<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostUrl;
use Validator;

class PostController extends Controller
{
    /** create post function start */
    public function postCreate(Request $request){
        try{
            $validator = Validator::make($request->all(),[
                'post_type'=>'required|in:News,Rebate',
                'post_title'=> 'required',
                'post_url[]'=>'nullable',
                'post_images[]'=>'nullable',
                'post_description'=>'required'
            ]);
            if($validator->fails()){
                return response()->json([
                    'status'=> false,
                    'message'=> $validator->errors()->first(),
                    'data'=>(object)[],
                ]);
            }



        }catch(\Exception $e){
            return response()->json([
                'status'=> false,
                'message'=> $e->getMessage(),
                'data'=>(object)[],
            ]);
        }
    }
}
