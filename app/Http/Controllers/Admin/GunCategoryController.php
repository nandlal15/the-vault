<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FirearmAccessory;
use App\Models\GunDetail;
use Illuminate\Http\Request;
use App\Models\GunCategory;
use App\Models\DropdownOption;
use DataTables;
use Validator;
use Session;



class GunCategoryController extends Controller
{
  
    /**gun category list function start*/
    public function categoryList(Request $request)
    {

        $title = "Category List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        //dd($request);
        if ($request->ajax()) {
            $data = GunCategory::latest()->where('deleted_at',0)->where('status',1)->get();
            
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="action-width"><a href="' . url('admin/category/edit/' . $row->id) . '" ><button class="btn btn-primary btn-sm updateData ml-2"><i class="icon-open" aria-hidden="true"></i></button></a>
                    <a href="' . url('admin/category/delete/' . $row->id) . '"  ><button class="btn btn-primary btn-sm updateData ml-2"><i class="bi bi-x-square"></i></button></a></div>';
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
        return view('admin/category/index', compact('title', 'breadcrumbs'));
    }
    /**gun category list function start/

    /** create function start*/
    public function createCategory(Request $request) {
        $title = "Category Create";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        return view('admin.category.create', compact('title', 'breadcrumbs'));
    }
    /** create function end*/
    

    /** Category Store function Start */
    public function store(Request $request){     
     
        try {
            
            $message = [
               'category_name.required'=> 'Please enter a vaild gun category',              
            ];
           
           $validator = Validator::make($request->all(),[
              'category_name'=> 'required|string|min:5|max:100',              
            ],$message);
           
            if($validator->fails()){
               $errors = $validator->errors();
               return back()->withErrors($errors)->withInput();
            } 
            else {
                $firearmcategory = new GunCategory();
                $firearmcategory->category_name = $request->category_name;           
                $firearmcategory->save(); 
                
                $categoryOption = new DropdownOption();
                $categoryOption->parameter_id = (integer)2;
                $categoryOption->option = $request->category_name;
                $categoryOption->save();          
                downloadTemplate();

               $res =  json_encode([
                'status' => true, 
                'message' => __("Firearm category created successfully.")
            ]);
                return $res;
       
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
        $firearm = GunDetail::where('firearm_category_id',$id)->first();
        if($firearm->count() > 0){
            return response()->json([
                'status'  => false,
                'message' => "Category status can't be changed because it's already used.",
                'val'     => $row->status,
            ]);            
            
        }
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json([
            'status'  => true,
            'message' => "Category status update successfully.",
            'val'     => $row->status,
        ]);  

       
    }
    /** gun category status update function end*/

   
    /** gun category edit function start */
    public function edit($id)
    {
        $title = "Edit GunCategory";
        $breadcrumbs = [
            ['name' => 'Edit GunCategory', 'relation' => 'Current', 'url' => '']
        ];

        $category = GunCategory::find($id);
        if ($category) {
            return view('admin/category/edit', compact('title', 'breadcrumbs', 'category'));
        } else {
            return redirect('admin/users-list')->with('error_msg', "user does not exist.");
        }
    }
    /** gun category edit function end */

    /** gun category update function start*/  
    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [               
                'category_name' => 'required|max:100|min:5',                           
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

                    $category = GunCategory::find($id);
                    $categoryOption = DropdownOption::where('option',$category->category_name)->first();

                    $category->category_name = $request->category_name;
                    $category->save();
                    // dd($category);

                    //drop down list manufacturer update  
                    $categoryOption->option = $request->category_name;
                    $categoryOption->save();
                    downloadTemplate();

                    if ($category) {
                        return ['status' => 'true', 'message' => __("Category updated successfully.")];
                        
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
        try{

            $gun_category = GunCategory::find($id);
            $firearm = GunDetail::where('firearm_category_id',$id)->first();
            if($firearm->count() > 0){
                return redirect()->back()->with('error_msg', "Category can't be deleted because it's already used.");
            }
            $categoryOption = DropdownOption::where('option',$gun_category->category_name)->first();
            
            $gun_category->deleted_at =1; 
            $gun_category->save();   
            
            //manufacturer delete then dropdown list option delete
            $categoryOption->delete();
            downloadTemplate();
             
            return redirect()->back()->with('success_msg', "Category deleted successfully.");
        } catch(\Exception $e){
            return [
                'status' => 'false', 
                'message' => $e->getMessage(),
                'data'=>(object)[]
            ];
        }
    }
    /** gun category delete function end*/

    
}
