<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\FirearmAccessory;
use Illuminate\Http\Request;
use App\Models\GunCategory;
use App\Models\GunDetail;
use App\Models\Menufracturer;
use App\Models\DropdownOption;
use App\Models\AccessoriesDropdownOption;
use DataTables;
use Validator;
use Session;

class MenufracturerController extends Controller
{
   
    /**gun category list function start*/
    public function makersList(Request $request)
    {

        $title = "Manufacturer List";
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
     
         $title = "Manufacturer Create";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        return view('admin.menufracturer.create', compact('title', 'breadcrumbs'));
    }
    /** create function start*/

    /** Category Store function Start */
    public function store(Request $request){
      
        // print_r($request->all());die;
        try {
            
            $message = [
               'makers_name.required'=> 'Please enter a vaild manufacturer name',              
            ];
           
           $validator = Validator::make($request->all(),[
              'makers_name'=> 'required|string|max:100',              
            ],$message);
           
            if($validator->fails()){
            // dd('hello');
               $errors = $validator->errors();
               return back()->withErrors($errors)->withInput();
            } 
            else {

                $firearmMenufracturer = new Menufracturer();
                $firearmMenufracturer->manufacturer_name = $request->makers_name;
                $firearmMenufracturer->save();      
                
                $manufacturer = new DropdownOption();
                $manufacturer->parameter_id = (integer)5;
                $manufacturer->option = $request->makers_name;
                $manufacturer->save(); 
                
                $manufacturer_option = new AccessoriesDropdownOption();
                $manufacturer_option->accessory_parameter_id = (integer)4;
                $manufacturer_option->accessory_option = $request->makers_name;
                $manufacturer_option->save(); 
                
                downloadTemplate();
                downloadAccessoryTemplate();      
                
                return json_encode([
                    'status' => true, 
                    'message' => __("Firearm manufacturer created successfully.")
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
        // dd($id);
        $row = Menufracturer::whereId($id)->first();
        $firearm = GunDetail::where('manufacturer_id',$id)->first();
        $accessory = FirearmAccessory::where('manufacturer_id',$id)->first();
        if($firearm->count() > 0 || $accessory->count() > 0) {
            return response()->json([
                'status'  => false,
                'message' => "Manufacturer status can't be changed because it's already used.",
                'val'     => $row->status,
            ]);

        }
        // dd($row);
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

            return response()->json([
                'status'  => true,
                'message' => "Manufacturer status update successfully.",
                'val'     => $row->status,
            ]);

        
    }
    /** gun category status update function start*/

    /** gun category edit function start */
    public function edit($id)
    {
        $title = "Edit Manufacturer";
        $breadcrumbs = [
            ['name' => 'Edit Manufacturer', 'relation' => 'Current', 'url' => '']
        ];

        $menufracturer = Menufracturer::find($id);
        if ($menufracturer) {
            return view('admin/menufracturer/edit', compact('title', 'breadcrumbs', 'menufracturer'));
        } else {
            return redirect('admin/menufracturer-list')->with('error_msg', "manufacturer does not exist.");
        }
    }
    /** gun category edit function end */

    /** gun category update function start*/
   
    public function update(Request $request, $id)
    {
        try {
           
            $validator = Validator::make($request->all(), [               
                'makers_name' => 'required|max:100',
               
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

                // dd($request->makers_name);

                    $menufracturer = Menufracturer::find($id);
                    $manufacturer = DropdownOption::where('option',$menufracturer->manufacturer_name)->first();
                        // dd($manufacturer);
                    if(!$manufacturer){
                        $manufacturer = new DropdownOption();
                        $manufacturer->parameter_id = (integer)5;
                        $manufacturer->option = $request->makers_name;
                        $manufacturer->save();
                    }else{

                    }
                    $manufacturer_option = AccessoriesDropdownOption::where('accessory_option',$menufracturer->manufacturer_name)->first();
                    if(!$manufacturer_option){
                        $manufacturer_option = new AccessoriesDropdownOption();
                        $manufacturer_option->accessory_parameter_id=(integer)4;
                        $manufacturer_option->accessory_option = $request->makers_name;
                        $manufacturer_option->save();
                    }else{
                        $manufacturer_option->accessory_option = $request->makers_name;
                        $manufacturer_option->save();
                    }
                                        
                    $menufracturer->manufacturer_name = $request->makers_name;
                    $menufracturer->save();                   
                    
                    //drop down list manufacturer update  
                    // $manufacturer->option = $request->makers_name;
                    // $manufacturer->save();

                    //accessory drop down list manufacturer update  
                    // $manufacturer_option->accessory_option = $request->makers_name;
                    // $manufacturer_option->save();

                    downloadTemplate();
                    downloadAccessoryTemplate();
                    

                    if ($menufracturer) {
                        return ['status' => 'true', 'message' => __("Manufacturer updated successfully.")];
                        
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
        $firearm = GunDetail::where('manufacturer_id',$id)->first();
        $accessory = FirearmAccessory::where('manufacturer_id',$id)->first();
        if($firearm->count() > 0 || $accessory->count() > 0) {
            return redirect()->back()->with('error_msg', "Manufacturer can't be deleted because it's already used.");
        }

        $manufacturer = DropdownOption::where('option',$gun_category->manufacturer_name)->first();
        $manufacturer_option = AccessoriesDropdownOption::where('accessory_option',$gun_category->manufacturer_name)->first();

        $gun_category->deleted_at = 1;
        $gun_category->save();

        //manufacturer delete then dropdown list option delete
        $manufacturer->delete();
        //accessories dropdown list option delete
        $manufacturer_option->delete();

        downloadTemplate();
        downloadAccessoryTemplate();
        
        // Session::
        return redirect()->back()->with('success_msg', "Manufacturer deleted successfully.");
    }
    /** gun category delete function end*/

}
