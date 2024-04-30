<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Condition;
use DataTables;
use Validator;
use Session;

class ConditionController extends Controller
{
     /**Condition list function start*/
     public function conditionList(Request $request)
     {
 
         $title = "Condtion List";
         $breadcrumbs = [
             ['name' => $title, 'relation' => 'Current', 'url' => '']
         ];        
         if ($request->ajax()) {
             $data = Condition::latest()->where('deleted_at',0)->where('status',1)->select('id','condition_title')->get();
             
             $table = DataTables::of($data)
 
                 ->addIndexColumn()
                 ->addColumn('action', function ($row) {
                     $btn = '<div class="action-width"><a href="' . url('admin/condition/edit/' . $row->id) . '" ><button class="btn btn-primary btn-sm updateData ml-2"><i class="icon-open" aria-hidden="true"></i></button></a>
                     <a href="' . url('admin/condition/delete/' . $row->id) . '"  ><button class="btn btn-primary btn-sm updateData ml-2"><i class="bi bi-x-square"></i></button></a></div>';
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
         return view('admin/condition/index', compact('title', 'breadcrumbs'));
     }
     /**Condition list function start/
 
     /** create function start*/
      public function createCondition(Request $request) {
         $title = "Condition Create";
         $breadcrumbs = [
             ['name' => $title, 'relation' => 'Current', 'url' => '']
         ];
         return view('admin.condition.create', compact('title', 'breadcrumbs'));
     }
     /** create function end*/
     
 
     /** Condition Store function Start */
     public function store(Request $request){     
         try {
             
            $message = [
                'condition_title.required'=> 'Please enter a vaild condition',              
            ];               
            
            $validator = Validator::make($request->all(),[
               'condition_title'=> 'required',              
            ],$message);
            
             if($validator->fails()){
                $errors = $validator->errors();
                return back()->withErrors($errors)->withInput();
             } 
             else {
                // dd($request->condition_title);
                 $condition = new Condition();
                 $condition->condition_title = $request->condition_title;           
                 $condition->save();    
                $res =  json_encode([
                 'status' => true, 
                 'message' => __("Condition created successfully.")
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
     /** Condition Store function End */
 
 
     /** Condition status update function start*/
     public function status(Request $request)
     {
         $id = $request->id;
         $row = Condition::whereId($id)->first();
         $row->status = $row->status == 1 ? 0 : 1;
         $row->save();
 
         return response()->json(['success' => 'Condition status update successfully.', 'val' => $row->status]);
     }
     /** Condition status update function end*/
 
    
     /** Condition edit function start */
     public function edit($id)
     {
         $title = "Edit Condition";
         $breadcrumbs = [
             ['name' => 'Edit Condition', 'relation' => 'Current', 'url' => '']
         ];
 
         $condition = Condition::find($id);
         if ($condition) {
             return view('admin/condition/edit', compact('title', 'breadcrumbs', 'condition'));
         } else {
             return redirect('admin/condition-list')->with('error_msg', "user does not exist.");
         }
     }
     /** Condition edit function end */
 
     /** Condition update function start*/  
     public function update(Request $request, $id)
     {
         try {
             $validator = Validator::make($request->all(), [               
                             'condition_title' => 'required',                           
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
 
                     $category = Condition::find($id);
                     $category->condition_title = $request->condition_title;
                     $category->save();
                     // dd($category);
 
                     if ($category) {
                         return ['status' => 'true', 'message' => __("Condition updated successfully.")];
                         
                     } else {
                         return ['status' => 'true', 'message' => __("Something went wrong, Please try again!")];
                     }
                 }
         
         } catch (\Exception $e) {
             return ['status' => 'false', 'message' => $e->getMessage()];
         }
     }
     /** Condition update function end*/
 
     /** Condition delete function start*/
     public function destroy(Request $request, $id){
         try{
 
             $condition = Condition::find($id);
             $condition->deleted_at = 1; 
             $condition->save();     
             return redirect()->back()->with('success_msg', "Condtion deleted successfully.");
         } catch(\Exception $e){
             return [
                 'status' => 'false', 
                 'message' => $e->getMessage(),
                 'data'=>(object)[]
             ];
         }
     }
     /** Condition delete function end*/
}
