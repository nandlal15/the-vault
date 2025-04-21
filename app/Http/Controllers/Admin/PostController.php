<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostImage;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Notification;
use App\Models\User;
use App\Models\Report;
use App\Lib\Uploader;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    /**post list show function start */
    public function postList(Request $request)
    {   
        $type = $request->type;
        // dd($request->type);
        $title = "Post List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];        
  
        if ($request->ajax()) {
           
            $data = Post::where('status',1);
            if($type == 'user'){
             
                $data->where('user_id','!=',null);
            }
            if($type == 'admin'){
                
                $data->where('user_type','admin');
            }
            $data->latest()->get();
            // dd($data);
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    if ($row->user_type == 'admin') {
                        $btn = '<div class="action-width">
                      
                        <a href="' . url('admin/posts/view/' . $row->id) . '"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>

                        <a href="' . url('admin/posts/edit/' . $row->id) . '" ><button class="btn btn-primary btn-sm updateData "><i class="icon-open" aria-hidden="true"></i></button></a>
                        
                        <a href="' . url('admin/posts/delete/' . $row->id) . '" id="cat_delete" ><button class="btn btn-primary btn-sm updateData"><i class="bi bi-x-square"></i></button></a>
                        
                        </div>';
                    } else {
                        $report = Report::where('user_id', $row->user_id)->first();     
                        if($report){
                            
                            $btn = '<div class="action-width"><a href="' . url('admin/posts/view/' . $row->id) . '"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>
                            <a href="' . url('admin/posts/delete/' . $row->id) . '" id="cat_delete" ><button class="btn btn-primary btn-sm updateData"><i class="bi bi-x-square"></i></button></a>
                            </div>';                            
                        }
                        else{

                            $btn = '<div class="action-width"><a href="' . url('admin/posts/view/' . $row->id) . '"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a></div>';
                        }
                    }
                    return $btn;
                })
                ->editColumn('status', function ($row) {
                    $status = ($row->status == 1) ? 'checked="checked"' : '';
                    return '<label class="switch"><input type="checkbox" ' . $status . ' class="status_togBtn" data-id=' . $row->id . ' id="togBtn"><div class="slider round"> <span class="on">Active</span>  <span class="off">Inactive</span></div></label>';
                })

                ->rawColumns(['action', 'status'])
                ->make(true);

            return $table;
        }

        return view('admin/posts/index', compact('title', 'breadcrumbs','type'));
    }
    /**post list show function start */


    /** create function start*/
    public function createPost(Request $request)
    {
        $title = "Post Create";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        return view('admin.posts.create', compact('title', 'breadcrumbs'));
    }
    /** create function start*/

    /** Category Store function Start */
    public function store(Request $request)
    { 
        // try { 
            $message = [
                'post_title.required'=>'Please enter your post title.',
                'post_type.required'=>'Please enter your post type.',
                'post_type.in' => 'Supported type is news and rebate',
                'post_desc.required'=>'Please enter your post description.',
                'post_url.required' => 'Please enter a valid URL',
                'post_url.0.required' => 'Please enter a valid URL',
                'post_url.0.url' => 'Please enter a valid URL',
                'post_image.required' => 'Must select an image.',
                'post_image.*.mimes' => 'Supported image formats are jpeg, png, jpg, and gif.',
               
            ];     
                $validator = Validator::make($request->all(), [
               
                'post_title' => 'required',
                'post_type' => 'required|in:news,rebate,News,Rebate',
                'post_desc' =>  $request->post_type == 'news' ? 'required|string|max:500' : 'nullable',
                'post_url.0' => $request->post_type == 'news' ? 'nullable' : 'required|url|min:1|url',
                'post_image'=> 'required',

            ],$message);
            
            if ($validator->fails()) {      
               return response()->json(['status' => false , 'error' => $validator->messages()], 200);
            } else {              

                $url = json_encode($request->post_url);
                $admin_post = new Post();
                $admin_post->user_id = 0;
                $admin_post->user_type = 'admin';
                $admin_post->post_title = $request->post_title;
                $admin_post->post_type = strtolower($request->post_type);
                $admin_post->post_description = $request->post_desc;
                
                if($request->post_type == 'News' || $request->post_type == 'news'){
                    if($request->post_url[0]==null){
                        
                       $admin_post->url = null;
                    }
                    else{
                    
                        $admin_post->url = json_encode($request->post_url);
                    }

                }
                else{
                    $admin_post->url = json_encode($request->post_url);
                }
                // $admin_post->url = $url ?? null;
                $admin_post->save();
               
                if (isset($request->post_image)) {
                    

                    foreach ($request->post_image as $images) {
                        $post_images = new PostImage();
                        $post_images->post_id = $admin_post->id;
                        if (isset($images)) {
                            $image = $images;
                            $imageName = time() . '.' . $image->extension();
                            $image->move(public_path('/uploads/post_images/'), $imageName);

                        }
                        $post_images->images = '/public/uploads/post_images/' . $imageName;
                        $post_images->save();
                    }
                }

                $admin_posts = Post::where('id',$admin_post->id)->with('post_images')->first();
                
              
                // $admin_post['$post_images'] = PostImage::latest()->get();

                $message = $request->post_type == "news" || $request->post_type == "News" ? "News post created." : "Rebate post created.";

                $title = $request->post_type == "news" ? 'News Post' : "Rebate Post";
                $type = $request->post_type == "news" ? 'news_post' : "rebate_post";
                $users = User::where('status',1)->where('deleted_at',0);
                if($request->post_type == "Rebate" || $request->post_type == "rebate"){
                    $users->where('is_free',1)->orWhere('is_premium',1);
                }
                elseif($request->post_type == "News" || $request->post_type == "news"){
                    $users->where('is_free',1)->orWhere('is_premium',1);
                }
                $all_users = $users->get();
                foreach($all_users as $all_user){
                    // notification content store  
                    Notification::create([                    
                        'user_id'=>0,
                        'receiver_id' => $all_user->id,
                        'title' => $title,                    
                        'notification_type' => $type,
                        'description' =>  $message,
                        'data'=> json_encode($admin_posts),                            
                    ]);                    
                }    

                // dd($all_users->pluck('id'));
                $value =[
                    'user_id'=>'0',
                    'receiver_id'=>$all_users->pluck('id')->toArray(),   
                    'notification_type'=>$type,
                    'title'=>$title,
                    'message'=>$message,    
                    'data'=>$admin_posts               
                ];  
    
                // send notification
                sendPushNotification($value);
                    
                // return json_encode([
                //     'status' => true, 
                //     'success' => __("Firearm Category add successfully."),
                //     'data'=> $admin_post
                // ]);

                return response()->json(['status'=>true ,'message'=>'Post created successfully.']);   


            }

        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => $e->getMessage(),
        //         'data' => []
        //     ]);

        // }
    }
    /** Category Store function End */

    
    /** view post function start */
    public function viewPost($id)
    {
        
        $title = "View Post";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        $post = Post::where('id',$id)->with('user')->first();
        $post_images = PostImage::where('post_id', $id)->get();
       
        
        if ($post) {
            return view('admin/posts/view-post', compact('title', 'breadcrumbs', 'post', 'post_images'));
        } else {
            
            return redirect('admin/posts-list')->with('error_msg', "post does not exist.");
        }
    }
    /** view post function end */
    
    
    /** Post edit function start */
    public function edit($id)
    {
        
        $title = "Edit Post";
        $breadcrumbs = [
            ['name' => 'Edit Post', 'relation' => 'Current', 'url' => '']
        ];

        $post = Post::find($id);
        // dd($post);
                
        if ($post) {
            return view('admin/posts/edit', compact('title', 'breadcrumbs', 'post'));
        } else {
            return redirect('admin/posts-list')->with('error_msg', "user does not exist.");
        }
    }
    /** Post edit function end */

    /** gun category update function start*/

    public function update(Request $request, $id)
    {
        try {
            // dd($request->all());
                $msg = [
                    'post_url.0.max'=>'The post url must not be greater then 250 characters.',
                ];
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'post_desc' => 'nullable',
                'post_url.0' =>'nullable|min:1|max:250',

            ],$msg);
            if ($validator->fails()) {
                return response()->json([
                    'status'=>false,
                    'error' => $validator->messages()
                ]);                        
                   
            } else {
                $data['post_url'] = array_filter($data['post_url'], function ($value) {
                    return $value !== null;
                });

                $post = Post::find($id);

                $post->post_description = $request->post_desc;
                $post->url = $data['post_url'];
                $post->save();               

                if ($post) {
                    return ['status' => 'true', 'message' => __("Post updated successfully.")];

                } else {
                    return ['status' => 'true', 'message' => __("Something went wrong, Please try again!")];
                }
            }

        } catch (\Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }
    /** gun category update function end*/

    /**  post status function start */
    public function status(Request $request)
    {
        $id = $request->id;
        $row = post::whereId($id)->first();
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json(['success' => 'Post status changed successfully.', 'val' => $row->status]);
    }
    /** post status function end */

    /** gun category delete function start*/
    public function destroy(Request $request, $id)
    {
        $post = Post::find($id);
        $post->delete();
        // Session::
        return response()->json(['success' => 'Post deleted successfully.']);
        // return redirect()->back()->with('success_msg', "post deleted successfully.");
    }
    /** gun category delete function end*/

    /** report list function start*/
    public function reportList(Request $request){
        try{
            $title = "Report List";
            
            $breadcrumbs = [
                ['name' => $title, 'relation' => 'Current', 'url' => '']
            ];            
           
            if ($request->ajax()) {
               
                $data = Report::select(
                    'posts.*',
                    DB::raw('MAX(reports.user_id) as reporter_user'),
                    'reports.post_id as report_post',
                    DB::raw('MAX(reports.description) as report_description'),
                    DB::raw('MAX(users.id) as user_id'),
                    DB::raw('MAX(users.user_name) as user_name'),
                    DB::raw('COUNT(*) as report_count')
                )
                ->join('posts', 'posts.id', '=', 'reports.post_id')                
                ->join('users', 'users.id', '=', 'reports.user_id')                
                ->where('reports.post_id', '!=', 0)
                ->groupBy('reports.post_id', 'posts.id', 'posts.post_title', 'posts.post_type', 'posts.post_description', 'posts.url', 'posts.user_id', 'posts.user_type', 'posts.status', 'posts.created_at', 'posts.updated_at')
                ->get();     
               
                $table = DataTables::of($data)
    
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                    //    dd($row);
                        $btn = '<div class="action-width">
                        <a href="' . url('admin/report/view-report/' . $row['report_post']) . '"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>
                        </div>';
                        return $btn;
                    })
                  
                    ->rawColumns(['action'])
                    ->make(true);
    
                return $table;
            }
                return view('admin.report.index',compact('title', 'breadcrumbs',));         

      

        } catch(\Exception $e){
               return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }
    /** report list function start*/

    /** reported post delete function start*/
    public function reportPostDelete($id){
        try{
            // dd($id);        
            $delete = Post::where('id',$id)->first();
            $delete->delete();
            $report = Report::where('post_id',$id)->first();
            $report->delete();
            $notification = Notification::where('report_post_id',$id)->first();
            $notification->delete();        
            
            return redirect()->route('admin.report-list')->with('success_msg','Reported post deleted successfully');
        
        }catch(\Exception $e){
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }
    /** reported post delete function end*/

    /** view report function start*/
    public function viewReport(Request $request, $id)
    { 
        try{
            $title = "View Report";
            $breadcrumbs = [
                ['name' => $title, 'relation' => 'Current', 'url' => '']
            ]; 
            
            $report_post = Post::where('id',$id)->with('post_images','reports','reports.report_post_user')->first();
                // dd($report_post);

            if ($request->ajax()) {
               
                $data = Report::where('post_id',$id)
                ->select('reports.*','users.id','users.user_name')
                ->join('users','users.id','=','reports.user_id')
                ->get();
                   
                 $table = DataTables::of($data)
                 ->addIndexColumn()            
                    ->make(true);
    
                return $table;
            }
                               
            
            return view('admin/report/view-report', compact('title', 'breadcrumbs', 'report_post',));
        } catch(\Exception $e){
            return ['status' => 'false', 'message' => $e->getMessage()];
        }       
    }
    /** view report function end*/ 
    
    /** notification count read function start*/
    public function notificatinRead(Request $request){
        try{
            $title = "Notification List";
            $breadcrumbs = [
                ['name' => $title, 'relation' => 'Current', 'url' => '']
            ];    
    
            if ($request->ajax()) {
               
                $data = Notification::where(['is_read' => 0, 'notification_type' => 'post-report'])->get();
                // dd($data);
               
                $table = DataTables::of($data)

                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                    //    dd($row);
                        $btn = '<div class="action-width">
                        <a href="' . url('admin/notification/view-notification/' . $row['id']) . '"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>
                        </div>';
                        return $btn;
                    })
                  
                    ->rawColumns(['action'])
                    ->make(true);
    
                return $table;
            }       
        
            return view('admin.notification.index',compact('title', 'breadcrumbs'));

        } catch(\Exception $e){
               return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }
    /** notification count read function end*/
    
     /** view report function start*/
    public function viewNotification(Request $request, $id)
    {
        try{
           
             $title = "View Notification";
             $breadcrumbs = [
                 ['name' => $title, 'relation' => 'Current', 'url' => '']
             ];    
            //notification status update user read    
             $notification = Notification::where('id',$id)->first();                
             $notification->is_read =1;
             $notification->save();
            
             //post detail of report 
             $report_post = Post::where('id',$notification->report_post_id)->with('post_images','reports','reports.report_post_user')->first(); 
                        
            
           // dd($report_post);
             if ($request->ajax()) {
                //report data with reporter name 
                 $data = Report::where('post_id',$notification->report_post_id)
                 ->select('reports.*','users.id','users.user_name')
                 ->join('users','users.id','=','reports.user_id')
                 ->get();
                    
                  $table = DataTables::of($data)
                  ->addIndexColumn()            
                     ->make(true);
     
                 return $table;
             }                    
             
             return view('admin/notification/view-notification', compact('title', 'breadcrumbs', 'report_post'));
         } catch(\Exception $e){
             return ['status' => 'false', 'message' => $e->getMessage()];
         }
        
     }
     /** view report function end*/ 

      /** reported post delete function start*/
    public function reportNotificationPostDelete($id){
        try{
            // dd($id);        
            $delete = Post::where('id',$id)->first();
            $delete->delete();
            $report = Report::where('post_id',$id)->first();
            $report->delete();
            $notification = Notification::where('report_post_id',$id)->first();
            $notification->delete();        
            
            return redirect()->route('admin.notification')->with('success_msg','Reported post deleted successfully.');
        
        }catch(\Exception $e){
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }
    /** reported post delete function end*/

     





}
