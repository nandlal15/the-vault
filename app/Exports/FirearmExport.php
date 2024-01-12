<?php

namespace App\Exports;

use App\Models\GunDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FirearmExport implements FromCollection, WithHeadings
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


                $baseURL= env('APP_URL');
                $image = $firearm_export->firearm_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
                    return $baseURL . $imagePath;
                })->implode(',');       


                $firearm_accessory =[];
                $accessories = $firearm_export->firearm_accessories;
                foreach($accessories as $accessory){
                    // dd($accessory->accessories_images->pluck('image'));
                    $firearm_accessory['id'] = $accessory->id;
                    $firearm_accessory['name'] = $accessory->name;
                    $firearm_accessory['manufacturer name'] =$accessory->accessories_menufracturers->manufacturer_name;
                    $firearm_accessory['model name'] = $accessory->model_name;
                    $firearm_accessory['condition'] = $accessory->accessory_condition;
                    $firearm_accessory['market value'] = $accessory->market_value;
                    $firearm_accessory['cost'] = $accessory->cost;     
                    $firearm_accessory['images'] = $accessory->accessories_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
                        return $baseURL . $imagePath;
                    })->implode(',');       
                
                    // dd($firearm_export->manufacturer_name);
                    
                }
            
                $datas = [
                    'id'=>$firearm_export->id,
                    'User Id' => $firearm_export->user->user_name,
                    'Firearm Name' => $firearm_export->firearm_name,
                    'Category Name' => $firearm_export->category_name,
                    'Model' => $firearm_export->model_name, 
                    'Serial Number' => $firearm_export->serial_number, 
                    'Manufacturer Name' => $firearm_export->manufacturer_name,  
                    'Condition' => $firearm_export->firearm_condition,
                    'Market Value' => $firearm_export->firearm_market_value,
                    'Cost' => $firearm_export->	firearm_cost,
                    'firearm_images'=>$image,
                    'firearm_accessory'=>$firearm_accessory,    
                    
                ];
            

            if ($firearm_export) {
                $firearmExports->push($datas);
            }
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
            'Firearm Accessory'
        ];
    }
}
