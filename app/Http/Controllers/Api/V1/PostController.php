<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\Report;
use App\Models\Notification;
use App\Models\User;
use Validator;
use JWTAuth;

class PostController extends Controller
{
    /** globle post list function start*/
    public function postList(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'post_type' => 'required|in:news,rebate',
                'post_search' => 'nullable',

            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $report_user = Report::where('user_id',$user_id)->get();
            $post_id =$report_user->pluck('post_id')->toArray();
            $report_id =$report_user->pluck('user_id')->toArray();
            // echo "pre";print_r($report_id);exit;
            if(isset($request->post_search)){
                $post_search = Post::where('post_title', 'like','%'.$request->post_search.'%')
                ->where('user_id','!=',$user_id)
                ->whereNotIn('user_id',$report_id)
                ->whereNotIn('posts.id',$post_id)
                ->where('status', 1)
                ->with('user', 'post_images')
                ->where('deleted_at', 0)
                ->where('post_type', $request->post_type)
                ->orderBy('id','desc')
                ->paginate(10);

                return response()->json([
                    'status' => true,
                    'message' => 'search post list',
                    'data' => $post_search,
                ]);
            }else{
          
                $query = Post::where('status', 1)
                ->where('post_type', $request->post_type)
                ->with('user','post_images')
                ->where('deleted_at', 0)
                ->where('user_id','!=',$user_id);
                if($report_user){
                    $query->whereNotIn('posts.id',$post_id);
                    $query->whereNotIn('user_id',$report_id);
                }
                $posts = $query->orderBy('id','desc')->paginate(10);

                if (!$posts) {
                    return response()->json([
                        'status' => false,
                        'message' => 'posts list not found,',
                        'data' => (object) []
                    ]);
                } else {
                    return response()->json([
                        'status' => true,
                        'message' => 'posts list',
                        'data' => $posts
                    ]);
                }
            }
            
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** globle post list function end*/

    /**user Post list function start */
    public function myPostList(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'post_type' => 'required|in:news,rebate',
                'post_search'=>'nullable'                
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

            if(isset($request->post_search)){
                $post_search = Post::where('post_title', 'like','%'.$request->post_search .'%')
                ->where('post_type',$request->post_type)
                ->where('user_id',$userId)
                ->where('status', 1)
                ->with('user', 'post_images')
                ->where('deleted_at', 0)
                ->orderBy('id','desc')
                ->paginate(10);
                // dd($post_search);  

                
                return response()->json([
                    'status' => true,
                    'message' => 'search post list',
                    'data' => $post_search,
                ]);
    
            }
            
            $posts = Post::where('user_id', $userId)->where('post_type', $request->post_type)->where('status', 1)->where('deleted_at', 0)->with('post_images','user')->paginate(10);
            if (!$posts) {
                return response()->json([
                    'status' => false,
                    'message' => 'posts list not found.',
                    'data' => (object) []
                ]);
            } else {
                return response()->json([
                    'status' => true,
                    'message' => 'Your posts list',
                    'data' => $posts
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /**user Post list function end */

    /** create post function start */
    public function createPost(Request $request)
    {
        try {            
                $validator = Validator::make($request->all(), [
                    'post_type' => 'required|in:news,rebate',
                    'post_title' =>$request->post_type == "news" ? 'required':'',
                    'post_url.*' => $request->post_type == "news" ? '':'required',
                    'post_images[]' => 'nullable',
                    'post_description' => $request->post_type == "news" ? 'required':''
                ]);
          
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            // $url = json_encode($request->post_url);
            $url = $request->post_url;
            $posts = new Post();
            $posts->user_id = $user_id;
            $posts->post_type = $request->post_type;
            $posts->post_title = ($request->post_title) ? $request->post_title : '';
            $posts->post_description = $request->post_description ? $request->post_description : '';
            $posts->url = $url ?? null;
            $posts->save();
        
            if (!empty($request->post_images)) {
            //    echo '<pre>';print_r($request->post_images);exit;
                foreach ($request->post_images as $images) {
                    $post_images = new PostImage();
                    $post_images->user_id = $user_id;
                    $post_images->post_id = $posts->id;
                    if (isset($images)) {
                        $image = $images;
                        $imageName = time() . rand(11, 99) . '.' . $image->extension();
                        $image->move(public_path('/uploads/post_images/'), $imageName);

                    }
                    $post_images->images = '/public/uploads/post_images/' . $imageName;
                    $post_images->save();
                }
            }
            
            $posts['user'] = User::where('id',$user_id)->where('deleted_at',0)->select('id','user_name','profile_picture')->first();
            $posts['post_images'] = PostImage::where('user_id', $user_id)->where('post_id', $posts->id)->select('id','post_id','images')->get();

            return response()->json([
                'status' => true,
                'message' => 'Post create successful.',
                'data' => $posts,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) [],
            ]);
        }
    }
    /** create post function end*/

    /** delete post function start*/
    public function postDetails(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'post_id' => 'required',             
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }

            $post = Post::where('id', $request->post_id)->where('status', 1)->where('deleted_at', 0)->with('post_images', 'user')->first();

            if (!$post) {
                return response()->json(['status' => true, 'message' => 'Post Does not Exist']);
            }

            return response()->json([
                'status' => true,
                'message' => 'post details',
                'data' => $post
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** delete post function end*/

    /** delete post function start*/
    public function deletePost(Request $request)
    {
        try {
            $data = $request->all();
            $validator = Validator::make($request->all(), [              
                'post_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            $userId = JWTAuth::parseToken()->authenticate()->id;

            $post = Post::where('id', $data['post_id'])->where('user_id', $userId)->where('status', 1)->where('deleted_at', 0)->first();

            if (!$post) {
                return response()->json(['status' => true, 'message' => 'Post Does not Exist']);
            } else {
                $post->deleted_at = 1;
                $post->save();
            }
            $post_image = PostImage::where('post_id', $request->post_id)->get();
            if (!$post_image) {
                return response()->json(['status' => true, 'message' => 'Post Images Does not Exist']);
            } else {
                foreach ($post_image as $image) {
                    $image->deleted_at = 1;
                    $image->save();
                }
            }
            return response()->json([
                'status' => true, 
                'message' => 'Post Deleted Successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** delete post function end*/

    /** Post Report function start */
    public function postReport(Request $request)
    {
        try {
            $data = $request->all();
            $validator = Validator::make($data, [               
                'post_id' => 'required',
                'description' => 'nullable'

            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            $user_id = JWTAuth::toUser(JWTAuth::getToken())->id;            
            $post = Post::where('id', $request->post_id)->with('post_images','user')->first();
            $post_user_id = $post->user_id;        
            $report = Report::where('post_id',  $request->post_id)->where('user_id', $user_id)->first();
           
            if ($report) {
                return response()->json(['status' => false, 'message' => 'Report Already Submited']);
            } else {

                $reports = new Report();
                $reports->post_user_id = $post_user_id;
                $reports->user_id = $user_id;
                $reports->description = $request->description ? $request->description:'';
                $reports->post_id = (integer)$request->post_id;              
                $reports->post_type = $request->post_type ?$request->post_type : '';
                $reports->save();

                Notification::create([                    
                    'user_id'=>$user_id,
                    'receiver_id' => $post_user_id,
                    'title' => 'post-report',                    
                    'notification_type' => "post-report",
                    'description' => $request->description ? $request->description:'',
                    'data'=>$post,
                    'report_post_id'=>$request->post_id,
                ]);

                // $post_user_id = $post->pluck('user_id')->toArray();
                // $value =[
                //     'user_id'=>$user_id,
                //     'receiver_id'=>$post_user_id,   
                //     'notification_type'=>'post-report',
                //     'message'=>$request->description,
                //     'title'=>$request->title,
                //     'data'=> $post
                // ];               
              
                // //notification send 
                // sendNotification($value);
           
                return response()->json([
                    'status' => true, 
                    'message' => 'your report submited', 
                    'data' => $reports
                ]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** Post Report function end*/

    /**edit post function start */
    public function updatePost(Request $request)
    {
        try {
            
            $validator = Validator::make($request->all(), [                   
                'post_description' => $request->post_type == "news" ? 'required': '',
                'post_url.*' => $request->post_type == "news" ? '': 'required',
                'post_id' => 'required'
            ]);         

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            $json =$request->post_url;

            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $post_update = Post::where('id', $request->post_id)->where('user_id', $user_id)->first();
            ;
            $post_update->post_description = $request->post_description ? $request->post_description : '';
            $post_update->url = $json;
            $post_update->save();

            return response()->json([
                'status' => true,
                'message' => 'post updated successful.',
                'data' => $post_update
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /**edit post function end */


    /** post search function start*/
    public function postSearch(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'post_search' => 'required',
                // 'post_type' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            }
            $post_search = Post::where('post_title', $request->post_search)->where('status', 1)->with('user', 'post_images')->where('deleted_at', 0)->get();
            // dd($post_search);          
            
            return response()->json([
                'status' => true,
                'message' => 'search post list',
                'data' => $post_search,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /** post search function end*/

    



}