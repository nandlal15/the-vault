<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Lib\Uploader;
use App\Models\User;
use App\Models\Post;
use App\Models\Report;
use App\Models\Like;
use App\Lib\Email;
use Validator;
use JWTAuth;
use Hash;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        try{
            $data = $request->all();
            $validator = Validator::make($data, [
                'post_image' => 'required|mimes:jpeg,png,jpg,gif,svg',
                'post_description' => 'nullable',
            ]);

            if($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            }else{
                    $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

                    if ($request->hasfile('post_image')) {
                        $destinationPath = '/uploads/post/';
    
                        if (!file_exists(public_path($destinationPath))) {
                            mkdir(public_path($destinationPath), 0777, true);
                        }
    
                        $responseData = Uploader::doUpload($request->file('post_image'), $destinationPath);
                        if ($responseData['status'] == "true") {
                            $data['post_image'] = $responseData['file'];
                        }
                    }
                      // Saving user data into table
                      $postData['user_id'] =  $userId;
                      $postData['post_image'] = $data['post_image'];
                      $postData['post_description'] = $data['post_description'];
                      $post = Post::create($postData);
                    return response()->json(['status' => true, 'message' => 'Created Successfully!', 'data' => $post ]);
                
            } 
        }catch (\Exception $e) { 
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

    public function deletePost(Request $request){
        try{
            $data = $request->all();
            $validator = Validator::make($data, [
                'post_id' => 'required',
            ]);

            if($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            }
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
            $post = Post::where('id' , $data['post_id'])->where('user_id' , $userId)->where('status', 1)->first();
            $report= Report::where('post_id' , $data['post_id']);
            $likes = Like::where('post_id' , $data['post_id']);
            $comments = Comment::where('post_id', $data['post_id']);
            //dd($userId);
            if(!$post){
                 return response()->json(['status' => true, 'message' => 'Post Does not Exist' ]);
            }

            $post->delete();
            $report->delete();
            $likes->delete();
            $comments->delete();

            return response()->json(['status' => true, 'message' => 'Deleted Successfully!' ]);

        }catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

    public function myPostList(Request $request){
        try{
                $data = $request->all();
                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
                $posts = Post::where('user_id' , $userId)->where('status', 1)->latest()->paginate(10);
                //$postCount = $posts->count();
                 return response()->json(['status' => true, 'message' => 'Your posts list', 'data' => $posts ]);
                   
            
        }catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

    // public function postList(Request $request){
    //     try{
    //             $data = $request->all();
    //             $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
    //             $posts = Post::where('status', 1)->latest()->paginate(10);
    //             return response()->json(['status' => true, 'message' => 'posts list', 'data' => $posts ]);
                
    //     }catch (\Exception $e) {
    //         return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
    //     }
    // }


    public function postList(Request $request){
        try {
            $data = $request->all();
            $validator = Validator::make($data, [
                'user_name' => 'nullable',
            ]);

            if($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            }

            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
             $query = Post::where('status', 1)->latest();
           // $query = Post::where('status', 1)->where('user_id', '<>', $userId)->latest();
            
            // Check if the request includes a user's name to search for
            if (isset($data['user_name'])) {
                $query->whereHas('user', function ($q) use ($data) {
                    $q->where('user_name', 'like', '%' . $data['user_name'] . '%');
                });
            }
    
                $posts = $query->paginate(10);
                return response()->json(['status' => true, 'message' => 'posts list', 'data' => $posts ]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    
    public function postLikeDislike(Request $request){
        try{
            $data = $request->all();
            $validator = Validator::make($data, [
                'post_id' => 'required',
            ]);
            if($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            }
                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
                $like = Like::where('post_id' ,$data['post_id'])->where('user_id',$userId)->first();
                $post = Post:: where('id' ,$data['post_id'])->where('status' , 1)->first();

       
                if (empty($post)) {
                    return response()->json(array('status' => false, 'message' => "Post does hide by admin"));
                }
    
        if($like){
            $like->delete();
            return response()->json([ 'status' => true, 'message' => "this post is unlike" ]);
        }else{
            
                $likedata = Like::create([
                "user_id" => $userId,
                "post_id" => $data['post_id'],
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'this post is liked',
                'data' => $likedata 
            ]);
         }
        
        }catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

    public function postComment(Request $request){
        try{
            $data = $request->all();
            $validator = Validator::make($data, [
                'post_id' => 'required',
                'comment' => 'required'
                
            ]);
            if($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            }
                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
                $post = Post:: where('id' ,$data['post_id'])->first();

                    $commentData['user_id'] = $userId;
                    $commentData['post_id'] = $data['post_id'];
                    $commentData['comment'] = $data['comment'];
                    
                    $comment = Comment::create($commentData);
                   
                return response()->json(['status' => true, 'message' => 'Your Comment Submited', 'data' => $post ]);

        }catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

    public function postReport(Request $request)
    {
        try{
            $data = $request->all();
            $validator = Validator::make($data, [
                'post_id' => 'required',
                'report' => 'required'
                
            ]);
            if($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            }
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
           
             $post = Post:: where('id' ,$data['post_id'])->first();
             $post_userId = $post->user_id;
            
            $report = Report::where('post_id' , $data['post_id'])->where('report_user_id' , $userId)->first();
           // dd($likes);
            if($report)
            {
                return response()->json(['status' => false, 'message' => 'Report Already Submited']);
            }else{

                $reportData['post_user_id'] = $post_userId;
                $reportData['post_id'] = $data['post_id'];
                $reportData['report_user_id'] = $userId;
                $reportData['report'] = $data['report'];
    
                $report = Report::create($reportData);
    
                return response()->json(['status' => true, 'message' => 'your report submited', 'data' => $report ]);

            }
            
        }catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }



} 