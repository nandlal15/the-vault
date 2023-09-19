<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
//use App\Models\AppPage;
use App\Models\Pages;
use App\Models\Setting;
//use App\Models\Category;

use DataTables;

class AppPageController extends Controller
{


    /**
     * Show AppPages.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function appPageList()
    {
        $title = "AppPages List";
		return view('admin/page/appPageList',compact('title'));
    }

    /**
     * Show the appPage list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function showAppPageList()
    {
        $appPage = Pages::orderBy('created_at', 'desc')->get();

        return Datatables::of($appPage)
            ->addIndexColumn()
            // ->addColumn('action', function ($row) {
            //     $btn = '<div class="action-width">';
            //     $btn .= '<button type="button" class="btn btn-primary btn-sm updateData" onclick="getAppPageDetail(' . $row->id . ')"></button>';
            //     // <a href="' . url('admin/users/view/' . $row->id) . '" ><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>

            //     $btn .= '<a href="'.route('show-custom-page',$row->slug).'" target="_blank" class="btn btn-info">View</button>';
            //     $btn .= '</div';
            //     return $btn;
            // })
            ->addColumn('action', function ($row) {
                $btn = '<div class="action-width"><a href="'.route('show-custom-page',$row->slug).'"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>
                <a onclick="getAppPageDetail(' . $row->id . ')"><button class="btn btn-primary btn-sm updateData ml-2"><i class="icon-open" aria-hidden="true"></i></button></a></div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    /**
     * View appPage detail
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function viewAppPageDetail(Request $request)
    {
        $appPage = Pages::where('id', $request->id)->first();

        return response()->json($appPage, 200);
    }
    /**
     * Edit AppPage
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function editAppPage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_id' => 'required',
            'page_title' => 'required',
            'page_content' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors());
        }

        $appPage = Pages::whereId($request->page_id)->first();
        if ($appPage) {
            $appPage->title = $request->get('page_title');
            $appPage->description = $request->get('page_content');
            $appPage->save();

            return redirect()->back()->with(['type' => 'success', 'status' => 'App Page successfully updated']);
        } else {
            return redirect()->back()->with(['type' => 'danger', 'status' => 'App Page not found']);
        }
    }



  

}
