<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
      // dd($request);
        if ($request->ajax()) {
            $data = Post::latest()->get();
            // dd($data);
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="action-width"><a href="' . url('admin/posts/view/' . $row->id) . '" target="_blank"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a></div>';
                    return $btn;
                })
                ->editColumn('status', function ($row) {
                    $status = ($row->status == 1) ? 'checked="checked"' : '';
                    return '<label class="switch"><input type="checkbox" ' . $status . ' class="status_togBtn" data-id=' . $row->id . ' id="togBtn"><div class="slider round"> <span class="on">Active</span>  <span class="off">Inactive</span></div></label>';

                   // return '<label class="switch"><input type="checkbox" ' . $status . ' class="togbtn" data-id=' . $row->id . ' id="togBtn"><div class="slider round"> <span class="on">Active</span>  <span class="off">Inactive</span></div></label>';
                })
                // ->editColumn('created_at', function ($row) {
                //     return '<td>' . $row->created_at->format('m/d/Y') . '</td>';
                // })

                ->rawColumns(['action', 'status'])
                ->make(true);

            return $table;
        }
        return view('admin/post/index', compact('title', 'breadcrumbs'));
    }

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

         $post = Post::where('id',$id)->with('post_images')->first();
         dd($post);
         $reports = Report::with('user')->where('post_id' , $id)->get();
       // dd($reports);
        if ($post) {
            return view('admin/post/view-post', compact('title', 'breadcrumbs', 'post' , 'reports'));
        } else {
            // return abort(404, 'Page not found.');
            return redirect('admin/posts-list')->with('error_msg', "post does not exist.");
        }

    }

    public function reportList(Request $request)
    {
        
        //dd('test');
        $title = "Report List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
      // $data = Post::withCount('reports')->latest()->get();
       //dd($data);

        if ($request->ajax()) {
            //$data = Post::latest()->get();
            $data = Post::withCount('reports')->latest()->get();
            //dd($data);
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="action-width"><a href="' . url('admin/posts/view/' . $row->id) . '" target="_blank"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a></div>';
                    return $btn;
                })
                ->editColumn('status', function ($row) {
                    $status = ($row->status == 1) ? 'checked="checked"' : '';
                    return '<label class="switch"><input type="checkbox" ' . $status . ' class="status_togBtn" data-id=' . $row->id . ' id="togBtn"><div class="slider round"> <span class="on">Active</span>  <span class="off">Inactive</span></div></label>';

                   // return '<label class="switch"><input type="checkbox" ' . $status . ' class="togbtn" data-id=' . $row->id . ' id="togBtn"><div class="slider round"> <span class="on">Active</span>  <span class="off">Inactive</span></div></label>';
                })
                // ->editColumn('created_at', function ($row) {
                //     return '<td>' . $row->created_at->format('m/d/Y') . '</td>';
                // })

                ->rawColumns(['action', 'status'])
                ->make(true);

            return $table;
        }

        return view('admin/report/index', compact('title', 'breadcrumbs'));

    }

}
