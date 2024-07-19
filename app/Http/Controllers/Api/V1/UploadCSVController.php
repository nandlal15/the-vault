<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use JWTAuth;
use App\Models\GunDetail;
use App\Models\GunCategory;
use App\Models\Condition;
use App\Models\Menufracturer;
use App\Models\FirearmImage;
use App\Models\FirearmAccessory;
use App\Models\DropdownOption;
use App\Models\AccessoriesDropdownOption;
use App\Models\User;
use App\Models\ApiLog;

class UploadCSVController extends Controller
{
    // public function firearmUpload(Request $request){
    //     $validate = Validator::make($request->all(), [
    //         'csv' => 'required|mimes:csv,xlsx',
    //     ],[
    //         'csv.required' => 'CSV/XLSX file is required.',
    //     ]);  
        
    //     if ($validate->fails()) {
    //         return response()->json([
    //             'status' => false , 
    //             'message' => $validate->messages()->first()
    //         ], 200);
    //     }
    //     $user_id = JWTAuth::parseToken()->authenticate()->id;
        
    //     if ($request->hasFile('csv')) { 
    //         $image = $request->csv; 
            
    //         if($image->getClientOriginalExtension() == "csv"){
    //             $user_arr = $this->csvToArray($request->csv);
    //         }else{
    //             $user_arr = $this->xlsxToArray($request->csv);
    //         }         
    //         $user_arr = array_filter($user_arr, function ($row) {                
    //             return !empty(trim(implode('', $row)));
    //         });
            
                
    //         $emptyData    = [];
    //         $duplicateData = [];
    //         $wrongData = []; 
    //         $newDataInsrt=[];   

    //         if(empty($user_arr)){
    //             $status = false;
    //             $message ="CSV file is empty.";
    //         }          
            
    //         foreach ($user_arr as $key => $data) {  
    //             // dd($data['serial_number']);
    //             $user =User::where('status',1)->where('deleted_at',0)->where('id',$user_id)->first();                
    //             if (isset($data['caliber']) && isset($data['serial_number']) && isset($data['category_name'])) {
                    
    //                 if (empty($data['caliber']) || empty($data['serial_number']) || empty($data['category_name'])) {
    //                     $emptyData[] = $key + 1;                    
    //                 } 
    //                 // Handle firearm data                        
    //                 if($user->firearm_count <= 5 && $user->firearm_count > 0 && $user->is_premium == 0){
    //                     $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData,$wrongData ,$newDataInsrt);                  
    //                 }
    //                 elseif($user->firearm_count <= 25 && $user->firearm_count > 0 ){                            

    //                     $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData ,$wrongData,$newDataInsrt);    
    //                 }
    //                 elseif($user->firearm_count <= 75 && $user->firearm_count > 0 ){
                        

    //                     $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData ,$wrongData,$newDataInsrt);
    //                 }
    //                 elseif($user->subscription_plan_id == 'unlimitedvaultplanapp' && $user->is_premium == 1 ){                           

    //                     $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData,$wrongData,$newDataInsrt);                            
                                        
    //                 }else{
    //                     return response()->json([
    //                         'status'=>true,
    //                         'message'=>'You cannot upload CSV/XLSX file cause of firearms limit, Please purchase subscription.',
    //                         'data'=>(object)[]
    //                     ]);
    //                 }  
                                
                    
    //                 if ($firearm['status'] === false && empty($newDataInsrt)) {                          
    //                 //   dd($wrongData);
    //                     if(!empty($wrongData) && empty($duplicateData) && empty($emptyData)){
    //                         $status = false;
    //                         $message ="Firearms data is incorrect.";                 
    //                     }
    //                     else if(!empty($duplicateData) && empty($wrongData) && empty($emptyData) ){                                
    //                         $status = false;
    //                         $message = 'The firearms are already exist.';
    //                     }
    //                     else if(empty($duplicateData) && empty($wrongData) && !empty($emptyData) ){                                
    //                         $status = false;
    //                         $message = 'Requireds field are missing.';
    //                     }
    //                     else if(!empty($duplicateData) && !empty($emptyData) && !empty($wrongData)){                                
    //                         $status = false;
    //                         $message = 'The firearms is already exist but some rows are empty or incorrect.';
    //                     }
    //                     else if(!empty($emptyData) && !empty($wrongData) && empty($duplicateData) ){
    //                         // dd($emptyData);
    //                         $status = false;
    //                         $message = 'Firearms data is incorrect or missing.';
    //                     }
    //                     else if(!empty($wrongData) && !empty($duplicateData) && empty($emptyData)){
    //                         $status = false;
    //                         $message = 'Firearms data is incorrect or duplicate.';
    //                     }                           
    //                 }
    //                 else{  
    //                     if(!empty($newDataInsrt) && !empty($duplicateData)){
    //                         $status = true;
    //                         $message = "Firearms uploaded successfully";
    //                     }
    //                     elseif(!empty($newDataInsrt) && !empty($wrongData) || !empty($emptyData)){
    //                             $status = false;
    //                         $message = "Firearms uploaded successfully but few data are incorrect/missing.";
    //                     }
    //                     else{
    //                         $status = true;
    //                         $message = "Firearms uploaded successfully";

    //                         }

    //                 }
    //             } elseif (isset($data['accessory_name']) && isset($data['serial_number'])) {
                                            
    //                 if (empty($data['accessory_name']) || empty($data['manufacturer_name'])) {                       
    //                     $emptyData[] = $key + 1;
    //                 } 
    //                 // Handle accessory data                      
    //                 $accessory = $this->processAccessoryData($data, $key, $user_id, $wrongData);
    //                 if($accessory === null){
    //                         return response()->json([
    //                         'status' => false, 
    //                         'message' =>  'Releted firearms does not exist.',                    
    //                     ]);                            
    //                 }
    //                 if ($accessory['status'] === false) {
    //                     if(!empty($wrongData) && !empty($emptyData)){
    //                         $status = true;
    //                         $message = "Firearm accessories data is incorrect or missing.";

    //                     }
    //                     elseif(empty($wrongData) && !empty($emptyData)){
    //                         $status = true;
    //                         $message = "Firearm accessories data is missing.";            
    //                     }                           
                        
    //                 }else{
    //                     $status = true;
    //                     $message = "Firearm accessories uploaded successfully";
    //                 }
                                            
    //             }                   
                
    //         }    

    //         return response()->json([
    //             'status' => $status, 
    //             'message' => $message,
    //             // 'duplicateData' => $duplicateData
    //         ]);                
            
    //     }else{
    //         return respnse()->json([
    //             'status' => false, 
    //             'message' => 'Please add a CSV file.'
    //         ]);           
    //     }
    // }

    public function firearmUpload(Request $request){
        
        $validate = Validator::make($request->all(), [
            'csv' => 'required',
        ],[
            'csv.required' => 'CSV file is required.',
        ]);  
       
        if ($validate->fails()) {
            return response()->json(['status' => false , 'error' => $validate->messages(),'is'=>1], 200);
        }
        $user_id = JWTAuth::parseToken()->authenticate()->id;
         $image = $request->csv;
       

        if ($request->hasFile('csv')) {  
             // dd($request->csv);
            if($image->getClientOriginalExtension() == "csv"){
                $user_arr = $this->csvToArray($request->csv);
            }else{
                $user_arr = $this->xlsxToArray($request->csv);
            }  
            $user_arr = array_filter($user_arr, function ($row) {                
                return !empty(trim(implode('', $row)));
            });
                    // dd($user_arr[0]);  
            $emptyData    = [];
            $duplicateData = [];
            $wrongData = []; 
            $newDataInsrt=[];
               
            if(empty($user_arr)){
                $status = false;
                $message ="CSV/XLSX file is empty.";
            }    
            
           
            foreach ($user_arr as $key => $data) {  

                $user =User::where('status',1)->where('deleted_at',0)->where('id',$user_id)->first(); 
                             
                  
                if ($data['caliber'] && $data['serial_number'] && $data['category_name']) {

                    if (empty($data['caliber']) || empty($data['serial_number']) || empty($data['category_name'])) {
                                           
                        $emptyData[] = $key + 1;
                        
                    } 
                   
                    if($user->firearm_count <= 5 && $user->firearm_count > 0 && $user->is_premium == 0){
                        // dd('dsdfsd');
                        $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData,$wrongData ,$newDataInsrt);                  
                    }
                    elseif($user->firearm_count <= 25 && $user->firearm_count > 0 ){                        

                        $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData ,$wrongData,$newDataInsrt);    
                    }
                   elseif($user->firearm_count <= 75 && $user->firearm_count > 0 ){                       

                        $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData ,$wrongData,$newDataInsrt);
                    }
                    elseif($user->subscription_plan_id == 'unlimitedvaultplanapp' && $user->is_premium == 1 ){
                       

                        $firearm = $this->processFirearmData($data ,$key, $user_id, $duplicateData,$wrongData,$newDataInsrt);                            
                                     
                    }else{
                        return response()->json([
                            'status'=>true,
                            'message'=>'You cannot upload XLSX file cause of firearms limit, Please purchase subscription.',
                            'data'=>(object)[]
                        ]);
                    }  
                             
                    // dd($firearm['status']);
                    if ($firearm['status'] === false && empty($newDataInsrt)) {                          
                      
                        if(!empty($wrongData) && empty($duplicateData) && empty($emptyData)){
                            $status = false;
                            $message ="Firearms data is incorrect.";                 
                        }
                        else if(!empty($duplicateData) && empty($wrongData) && empty($emptyData) ){                                
                            $status = false;
                            $message = 'The firearms are already exist.';
                        }
                        else if(empty($duplicateData) && empty($wrongData) && !empty($emptyData) ){                                
                            $status = false;
                            $message = 'Requireds field are missing.';
                        }
                        else if(!empty($duplicateData) && !empty($emptyData) && !empty($wrongData)){                                
                            $status = false;
                            $message = 'The firearms is already exist but some rows are empty or incorrect.';
                        }
                        else if(!empty($emptyData) && !empty($wrongData) && empty($duplicateData) ){
                            // dd($emptyData);
                            $status = false;
                            $message = 'Firearms data is incorrect or missing.';
                        }
                        else if(!empty($wrongData) && !empty($duplicateData) && empty($emptyData)){
                            $status = false;
                            $message = 'Firearms data is incorrect or duplicate.';
                        }                           
                    }
                    else{  
                        if(!empty($newDataInsrt) && !empty($duplicateData)){
                            $status = true;
                            $message = "Firearms uploaded successfully";
                        }
                        elseif(!empty($newDataInsrt) && !empty($wrongData) || !empty($emptyData)){
                             $status = false;
                            $message = "Firearms uploaded successfully but few data are incorrect/missing.";
                        }
                        else{
                            $status = true;
                            $message = "Firearms uploaded successfully";

                         }

                    }
                } elseif (isset($data['accessory_name']) && isset($data['serial_number'])) {
                                         
                    if (empty($data['accessory_name']) || empty($data['manufacturer_name'])) {                       
                        $emptyData[] = $key + 1;
                    } 
                    // Handle accessory data                      
                    $accessory = $this->processAccessoryData($data, $key, $user_id, $wrongData);
                    if($accessory === null){
                         return response()->json([
                            'status' => false, 
                            'message' =>  'Releted firearms does not exist.',                    
                        ]);                            
                    }
                    if ($accessory['status'] === false) {
                        if(!empty($wrongData) && !empty($emptyData)){
                            $status = true;
                            $message = "Firearm accessories data is incorrect or missing.";

                        }
                        elseif(empty($wrongData) && !empty($emptyData)){
                            $status = true;
                            $message = "Firearm accessories data is missing.";            
                        }                           
                        
                    }else{
                        $status = true;
                        $message = "Firearm accessories uploaded successfully";
                    }                                  
                } else{
                    $status = false;
                    $message = 'Invalid xlsx file.';
                }
                               
            }           

            return response()->json([
                'status' => $status, 
                'message' => $message,               
            ]);               
          
        }else{
            return respnse()->json([
                'status' => false, 
                'message' => 'Please add a XLSX file.'
            ]);           
        }
    }

    function csvToArray($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return false;

        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (!$header){
                    $header = $row;                    
                }
                else{
                    if (count($row) == count($header)) {
                        $data[] = array_combine($header, $row);
                        // dd($data);
                    } else {
                        // Optionally, log a warning or handle the mismatch
                        error_log('Row does not match header column count: ' . json_encode($row));
                    }
            }
           
        }   
            fclose($handle);
        }
        // dd($data);
        return $data;
    }


    function xlsxToArray($filename = '', $sheetIndex = 0)
    {
        if (!file_exists($filename) || !is_readable($filename)) {
            return false;
        }

        // Load the spreadsheet file
        $spreadsheet = IOFactory::load($filename);

        // Select the desired sheet
        $sheet = $spreadsheet->getSheet($sheetIndex);

        // Get the highest row and column numbers referenced in the sheet
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        $header = null;
        $data = array();

        // Loop through each row of the sheet
        for ($row = 1; $row <= $highestRow; $row++) {
            $rowData = array();

            // Loop through each column in the row
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cellValue = $sheet->getCellByColumnAndRow($col, $row)->getValue();
                $rowData[] = $cellValue;
            }

            // Skip empty rows
            if (empty(array_filter($rowData))) {
                continue;
            }

            if (!$header) {
                $header = $rowData;
            } else {
                // Check if the number of columns in the current row matches the header
                if (count($rowData) == count($header)) {
                    $data[] = array_combine($header, $rowData);
                } else {
                    // Optionally, log a warning or handle the mismatch
                    error_log('Row does not match header column count: ' . json_encode($rowData));
                }
            }
        }
        // dd($header);
        return $data;
    }


    /** firearms upload function start */
    private function processFirearmData($data, $key, $user_id, &$duplicateData, &$wrongData , &$newDataInsrt) {   
       
        $data['caliber']  = strtolower(trim($data['caliber']));
        $data['category_name'] = strtolower(trim($data['category_name']));
        $data['serial_number'] = strtolower(trim($data['serial_number']));

        $validate = Validator::make($data, [
            'caliber'      => 'required',
            'category_name'     => 'required',
            'serial_number' => 'required',
            'model_name' => 'nullable',
            'manufacturer_name' => 'nullable',
            'condition' => 'nullable',
            'market_value' => 'nullable',
            'image'=> 'nullable',
        ]);
    
        if ($validate->fails()) {
            return ['status' => false, 'data' => $validate->messages()];
        } else {
            //  dd($data);
            // Process firearm data and save to database
            $condition = Condition::where('condition_title',$data['condition'])->first();
            // if(!$condition){
            //     if($data['condition']!='' && $data['condition'] != null){
            //      $conditions = new DropdownOption();
            //      $conditions->parameter_id = (integer)6;
            //      $conditions->option = $request->condition_title;
            //      $conditions->save(); 
                 
            //      $condition_option = new AccessoriesDropdownOption();
            //      $condition_option->accessories_parameters_id = (integer)6;
            //      $condition_option->accessory_opiton = $request->condition_title;
            //      $condition_option->save(); 
            //      downloadTemplate();
            //      downloadAccessoryTemplate();
            //     }
            // }
            $manufacturer = Menufracturer::where('manufacturer_name',$data['manufacturer_name'])->select('id')->first();

            // echo "<pre>====";
            // print_r($manufacturer->toArray());

            
            if(!$manufacturer){
                if($data['manufacturer_name']!='' && $data['manufacturer_name'] != null){
                    // dd($data);
                    
                    $manufacturer = new Menufracturer();
                    $manufacturer->manufacturer_name=$data['manufacturer_name'];
                    $manufacturer->save(); 
                    
                    $manufacturers = new DropdownOption();
                    $manufacturers->parameter_id = (integer)5;
                    $manufacturers->option = $data['manufacturer_name'];
                    $manufacturers->save();
                    
                    $manufacturer_option = new AccessoriesDropdownOption();
                    $manufacturer_option->accessory_parameter_id = (integer)4;
                    $manufacturer_option->accessory_option = $data['manufacturer_name'];
                    $manufacturer_option->save(); 
                    downloadTemplate();
                    downloadAccessoryTemplate();

                }

            }
            $category = GunCategory::where('category_name',$data['category_name'])->select('id')->first();
            // dd($category);
            $serialExist = GunDetail::where('serial_number',$data['serial_number'])->where('deleted_at',0)->first();
            if(!$category){
                $wrongData[] = $key + 1;  
                                           
            }
            else if ($serialExist) {
                $duplicateData[] = $key + 1;                         
            }
            else{  
                $firearm_upload = new GunDetail;
                $firearm_upload->user_id =$user_id;
                $firearm_upload->firearm_name = $data['caliber'];
                $firearm_upload->firearm_category_id = $category->id;
                $firearm_upload->serial_number = $data['serial_number'];                          
                $firearm_upload->model_name = $data['model_name'] ?? null;                           
                $firearm_upload->manufacturer_id = !empty($manufacturer->id) ? $manufacturer->id :null;
                $firearm_upload->firearm_condition = !empty($condition->condition_title) ? $condition->condition_title:null;                          
                $firearm_upload->firearm_market_value = (float)$data['market_value'];           
                $firearm_upload->firearm_cost = (float)$data['cost'];          
                if($firearm_upload->save()){
                    $newDataInsrt[] = $key + 1;
                    $user =User::where('status',1)->where('deleted_at',0)->where('id',$user_id)->first();
                    // print_r($user);
                    if($user->firearm_count != 0){
                        $user->firearm_count = $user->firearm_count -1;
                    }                   
                    $user->save();
                    // echo  "<firearmcount less>";
                    // print_r($user->firearm_count);                       
                    return ['status' => true];
                } 

               
            }
           
            return [
                'status' => false,                                       
            ];
                
            
        }
    }
    /** firearms upload function end */

    /** firearm accessory upload function start */
    private function processAccessoryData($data, $key, $user_id, &$wrongData) {
       
        $data['accessory_name']  = strtolower(trim($data['accessory_name']));
        $data['manufacturer_name'] = strtolower(trim($data['manufacturer_name']));
        $data['serial_number'] = strtolower(trim($data['serial_number']));
        // $data['accessory_condition'] = strtolower(trim($data['accessory_condition']));
        // dd($data['accessory_condition']);
        
       
        $validate = Validator::make($data, [
            'accessory_name' => 'required',
            'manufacturer_name' => 'required',            
            'serial_number' => 'required',            
        ]);
    
        if ($validate->fails()) {
            return ['status' => false, 'data' => $validate->messages()];
        } else {
            // Process accessory data and save to database
            $condition = Condition::where('condition_title',$data['accessory_condition'])->first();
            // dd($condition);
            if(!$condition){
                $wrongData[] = $key + 1;
            }            
            $manufacturer = Menufracturer::where('manufacturer_name',$data['manufacturer_name'])->select('id')->first();
            if(!$manufacturer){
                $wrongData[] = $key + 1;
            }
            
            $firearm = GunDetail::where('serial_number',$data['serial_number'])->where('deleted_at',0)->select('id')->where('user_id',$user_id)->first();
            if(!$firearm){
                $wrongData[] = $key + 1;
            }
            else{
                $accessory_upload = new FirearmAccessory;
                $accessory_upload->user_id =$user_id;
                $accessory_upload->name = $data['accessory_name'];
                $accessory_upload->firearm_id = $firearm->id;                                         
                $accessory_upload->manufacturer_id = !empty($manufacturer->id) ? $manufacturer->id :null;
                $accessory_upload->model_name = $data['accessory_model'] ?? null;                           
                $accessory_upload->accessory_condition = !empty($condition->condition_title) ?  strtolower(trim($condition->condition_title)):null;                          
                $accessory_upload->market_value = (float)$data['accessory_market_value'];           
                $accessory_upload->cost = (float)$data['accessory_cost'];                             
                $accessory_upload->save();  
                if($accessory_upload->save()){ 
                    return ['status' => true];
                }                        
                return ['status' => false];           
          
            }
             
              
        }
    }
    /** firearm accessory upload function end */

    /** download firearm template function start*/
    public function firearmTemplateDownload(){
        try{
             $firearm_template = url("public/firearm-template/firearms.xlsx");
             $accessories_template = url("public/firearm-template/accessories.xlsx");
             return response()->json([
                'status'=>true,              
                'firearm_template'=>$firearm_template,
                'accessories_template'=>$accessories_template,
             ]);

        }catch(\Exception $e){
            return response()->json([
                 'status'=>false,
                 'message'=>$e->getMessage(),
                 'data'=>(object)[]
            ]);
        }
    }
    /** download firearm template function end*/








}

