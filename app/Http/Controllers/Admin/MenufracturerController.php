<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GunCategory;
use App\Models\Menufracturer;
use DataTables;
use Validator;
use Session;

class MenufracturerController extends Controller
{
   
    /**gun category list function start*/
    public function makersList(Request $request)
    {

        $title = "Menufracturer List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        //dd($request);
        if ($request->ajax()) {
            $data = Menufracturer::latest()->where('deleted_at',0)->where('status',1)->get();
            
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="action-width"><a href="' . url('admin/menufracturer/edit/' . $row->id) . '" ><button class="btn btn-primary btn-sm updateData ml-2"><i class="icon-open" aria-hidden="true"></i></button></a><a href="' . url('admin/menufracturer/delete/' . $row->id) . '" ><button class="btn btn-primary btn-sm updateData ml-2"><i class="bi bi-x-square"></i></button></a></div>';
                    return $btn;
                })
                ->editColumn('status', function ($row) {
                    $status = ($row->status == 1) ? 'checked="checked"' : '';
                    return '<label class="switch"><input type="checkbox" ' . $status . ' class="togbtn" data-id=' . $row->id . ' id="togBtn"><div class="slider round"> <span class="on">Active</span>  <span class="off">Inactive</span></div></label>';
                })
                ->editColumn('created_at', function ($row) {
                    return '<td>' . $row->created_at->format('m/d/Y') . '</td>';
                })

                ->rawColumns(['action', 'status', 'created_at'])
                ->make(true);

            return $table;
        }
        return view('admin/menufracturer/index', compact('title', 'breadcrumbs'));
    }
    /**gun category list function start/

    /** create function start*/
     public function create(Request $request) {
        
        return view('admin.menufracturer.create');
    }
    /** create function start*/

    /** Category Store function Start */
    public function store(Request $request){
      
        // print_r($request->all());die;
        try {
            
            $message = [
               'makers_name.required'=> 'please enter the gun category',              
            ];
           
           $validator = Validator::make($request->all(),[
              'makers_name'=> 'required|string|min:5|max:100',              
            ],$message);
           
            if($validator->fails()){
               $errors = $validator->errors();
               return back()->withErrors($errors)->withInput();
            } 
            else {
                $firearmMenufracturer = new Menufracturer();
                $firearmMenufracturer->manufacturer_name = $request->makers_name;           
                $firearmMenufracturer->save();        
                return json_encode([
                    'status' => true, 
                    'message' => __("Firearm Menufracturer add successfully.")
                ]);
       
            }       
        
        } catch(\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);

        }

    }
    /** Category Store function End */


    /** gun category status update function start*/
    public function status(Request $request)
    {
        $id = $request->id;
        $row = GunCategory::whereId($id)->first();
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json(['success' => 'Menufracturer status update successfully.', 'val' => $row->status]);
    }
    /** gun category status update function start*/

    /** gun category edit function start */
    public function edit($id)
    {
        $title = "Edit Menufracturer";
        $breadcrumbs = [
            ['name' => 'Edit Menufracturer', 'relation' => 'Current', 'url' => '']
        ];

        $menufracturer = Menufracturer::find($id);
        if ($menufracturer) {
            return view('admin/menufracturer/edit', compact('title', 'breadcrumbs', 'menufracturer'));
        } else {
            return redirect('admin/menufracturer-list')->with('error_msg', "menufracturer does not exist.");
        }
    }
    /** gun category edit function end */

    /** gun category update function start*/
    // public function update(Request $request, $id)
    // {
    //     try {
            
    //         $validator = Validator::make($request->all(), [               
    //             'gun_category_name' => 'required|max:100|min:5',
               
    //         ]);
   
    //         if ($validator->fails()) {
    //             foreach ($validator->messages()->getMessages() as $field_name => $messages) {
    //                 if (!isset($firstError))
    //                     $firstError = $messages[0];
    //                 $error[$field_name] = $messages[0];
    //             }
    //             return response()->json(array(
    //                 'errors' => $validator->messages()
    //             ), 422);
    //         } else {
    //             // dd($request->all());
    //             $category = GunCategory::find($id);
    //             if($category && $category != "" && $category != null){
    //                 $category->gun_category_name = $request->gun_category_name;
    //                 $category->save();

    //                 dd($category);
    //                 return redirect()->back()->with(['status' => 'true', 'message' => __("User data updated successfully.")]);
    //             }        

    //         }
    //     } catch (\Exception $e) {
    //         return ['status' => 'false', 'message' => $e->getMessage()];
    //     }
    // }
    public function update(Request $request, $id)
    {
        try {

            $validator = Validator::make($request->all(), [               
                            'makers_name' => 'required|max:100|min:5',
                           
                        ]);
            if ($validator->fails()) {
                foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                    if (!isset($firstError))
                        $firstError = $messages[0];
                    $error[$field_name] = $messages[0];
                }

                return response()->json(array(
                    'errors' => $validator->messages()
                ), 422);
            } else {

                    $menufracturer = Menufracturer::find($id);
                    $menufracturer->menufracturer_name = $request->makers_name;
                    $menufracturer->save();
                    dd($menufracturer);

                    if ($menufracturer) {
                        return ['status' => 'true', 'message' => __("Menufracturer updated successfully.")];
                        
                    } else {
                        return ['status' => 'true', 'message' => __("Something went wrong, Please try again!")];
                    }
                }
        
        } catch (\Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }

    /** gun category update function end*/

    /** gun category delete function start*/
    public function destroy(Request $request, $id){
        $gun_category = Menufracturer::find($id);
        $gun_category->delete();
        // Session::
        return redirect()->back()->with('success_msg', "Menufracturer deleted successfully.");
    }
    /** gun category delete function end*/

}
