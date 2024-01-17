<?php

namespace App\Exports;

use App\Models\GunDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
// use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class FirearmExport implements FromCollection,WithTitle ,WithHeadings
{
    private $ids;

    public function __construct($ids)
    {
        $this->ids = $ids;
    }

    public function collection()
    {
        $firearmExports = collect();
    
        foreach ($this->ids as $id) {
            $firearm_export = GunDetail::where('firearms_detail.id', $id)
                ->where('firearms_detail.deleted_at', 0)
                ->with('firearm_images', 'firearm_accessories', 'firearm_accessories.accessories_images', 'firearm_accessories.accessories_menufracturers', 'user')
                ->leftJoin('firearm_categories', 'firearm_categories.id', '=', 'firearms_detail.firearm_category_id')
                ->leftJoin('firearm_menufracturers', 'firearm_menufracturers.id', '=', 'firearms_detail.manufacturer_id')
                ->select(
                    'firearm_categories.category_name',
                    'firearm_menufracturers.manufacturer_name',
                    'firearms_detail.*',
                )
                ->first();
    
            $baseURL = env('APP_URL');
            $image = $firearm_export->firearm_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
                return $baseURL . $imagePath;
            })->implode(',');
    
            $firearm_accessories = [];
            $accessories = $firearm_export->firearm_accessories;
    
            foreach ($accessories as $accessory) {
                $firearm_accessory = [
                    'name' => $accessory->name,
                    'manufacturer name' => $accessory->accessories_menufracturers->manufacturer_name,
                    'model name' => $accessory->model_name,
                    'condition' => $accessory->accessory_condition,
                    'market value' => $accessory->market_value,
                    'cost' => $accessory->cost,
                    'images' => $accessory->accessories_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
                        return $baseURL . $imagePath;
                    })->implode(','),
                ];
    
                $firearm_accessories[] = $firearm_accessory;
            }
            // dd($firearm_accessory);
            $datas = [
                'id' => $firearm_export->id,
                'User Id' => $firearm_export->user->user_name,
                'Firearm Name' => $firearm_export->firearm_name,
                'Category Name' => $firearm_export->category_name,
                'Model' => $firearm_export->model_name,
                'Serial Number' => $firearm_export->serial_number,
                'Manufacturer Name' => $firearm_export->manufacturer_name,
                'Condition' => $firearm_export->firearm_condition,
                'Market Value' => $firearm_export->firearm_market_value,
                'Cost' => $firearm_export->firearm_cost,
                'firearm_images' => $image,
               
            ];
    
            $firearmExports->push($datas);
            // $firearmExports->push(['firearm_accessories' => $firearm_accessories,]);
                     
        }
    
        return $firearmExports;
    } 

    public function headings(): array
    {
        return [
            'ID',
            'User Name',
            'Firearm Name',
            'Category Name',
            'Model',
            'Serial Number',
            'Manufacturer Name',
            'Condition',
            'Market Value',
            'Cost',
            'Firearm Images',
          
        ];
    }

    public function title(): string
    {
        return 'Firearm Details';
    }
    
    

    // public function sheets(): array
    // {
    //     $sheets = [];  
    //     $collections = array($this->collection());
    //     //    dd(is_array($array));   

    //     foreach ($collections as $firearmExport) { 
    //         // echo  "pre";
    //         // print_r($firearmExport);
    //         // exit;
    //         // dd($firearmExport);
    //         foreach($firearmExport as $a){
    //             // dd($a['firearm_details']);
    //             // echo  "pre";
    //             // print_r($a['firearm_details']);
    //             // exit;
    //             $firearmDetailsSheet = new FirearmDetailsSheet($a['firearm_details']);
    //             $firearmAccessoriesSheet = new AccessoryExport($a['firearm_accessories']);
    //             $sheets[] = [
    //                 'firearm_accessories' => $firearmAccessoriesSheet,
    //             ];
    //         }
    //         // $firearmAccessoriesSheet = new AccessoryExport($firearmExport['firearm_accessories']);
    //         // $firearmAccessoriesSheet = new AccessoryExport($firearmExport['firearm_accessories']);
    //         // dd($firearmAccessoriesSheet);
            
    //     }

    //     return $sheets;
    // }
}
