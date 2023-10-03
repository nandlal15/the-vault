<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostImage;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Report;
use App\Lib\Uploader;
use DataTables;
use Validator;

class PostController extends Controller
{
    public function postList(Request $request)
    {
        $title = "Post List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
    
        if ($request->ajax()) {
            $data = Post::latest()->get();    
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="action-width"><a href="' . url('admin/posts/view/' . $row->id) . '"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a></div>';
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
        return view('admin/posts/index', compact('title', 'breadcrumbs'));
    }

     /** create function start*/
     public function create(Request $request) {

         $title = "Post Create";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        return view('admin.posts.create',compact('title', 'breadcrumbs'));
    }
    /** create function start*/

    /** Category Store function Start */
    // public function store(Request $request){
      
    //     // print_r($request->all());die;
    //     try {
    //         // dd($request->all());
          
    //        $validator = Validator::make($request->all(),[
    //           'post_title' => 'required',
    //           'post_type'=>'required|in:news,rebate',
    //           'post_desc'=> 'required|string|max:500',
    //           'post_url.*'=> $request->post_type =='news' ? '':'required',
    //           ''
                         
    //         ]);
    //          dd($request->all());
    //         if($validator->fails()){
    //            $errors = $validator->errors();
    //            return back()->withErrors($errors)->withInput();
    //         } 
    //         else {
    //             $firearmcategory = new GunCategory();
    //             $firearmcategory->category_name = $request->category_name;           
    //             $firearmcategory->save();        
    //             return json_encode(['status' => true, 'message' => __("Firearm Category add successfully.")]);
       
    //         }       
        
    //     } catch(\Exception $e) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => $e->getMessage(),
    //             'data' => []
    //         ]);

    //     }

    // }
    /** Category Store function End */

    public function status(Request $request)
    {
        $id = $request->id;
        $row = post::whereId($id)->first();
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json(['success' => 'Post status changed successfully.', 'val' => $row->status]);
    }

    public function viewPost($id){

        $title = "View Post";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        // $post = Post::where('posts.id', $id)
        // ->leftJoin('post_images', 'post_images.post_id', '=', 'posts.id')
        // ->select('posts.*', 'post_images.images')
        // ->get()->toArray();
        $post=Post::find($id);
        $post_images = PostImage::where('post_id',$id)->get();
        // dd($post_images);       
        $reports = Report::with('user')->where('post_id' , $id)->get();
       
        if ($post) {
            return view('admin/post/view-post', compact('title', 'breadcrumbs', 'post' ,'post_images', 'reports'));
        } else {
           
            return redirect('admin/posts-list')->with('error_msg', "post does not exist.");
        }

    }
    

}
