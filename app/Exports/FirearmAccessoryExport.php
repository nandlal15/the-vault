<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\FirearmAccessory;
use Illuminate\Support\Collection;

class FirearmAccessoryExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($id)
    {
        $this->id = $id;
    }
    public function collection()
    {
        $firearm_accessory_export = FirearmAccessory::where('firearm_accessories.id', $this->id)->where('firearm_accessories.deleted_at',0)
        ->with('accessories_images','accessories_menufracturers','user','firearm')        
        ->select('firearm_accessories.id','firearm_accessories.user_id','firearm_accessories.name','firearm_accessories.firearm_id','firearm_accessories.model_name','firearm_accessories.manufacturer_id','firearm_accessories.accessory_condition','firearm_accessories.market_value','firearm_accessories.cost')  
        ->first();
        // dd($firearm_accessory_export);
        $baseURL= env('APP_URL');
        $image = $firearm_accessory_export->accessories_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
            return $baseURL . $imagePath;
        })->implode(',');

        $datas = [
            // 'id'=>$firearm_accessory_export->id,
            'serial_number' => $firearm_accessory_export->firearm->serial_number ?? '',
            'caliber' => $firearm_accessory_export->firearm->firearm_name ?? '',
            'accessory_name' => $firearm_accessory_export->name,
            'manufacturer_name' => $firearm_accessory_export->accessories_menufracturers->manufacturer_name,
            'accessory_model' => $firearm_accessory_export->model_name,            
            'accessory_condition' => $firearm_accessory_export->accessory_condition,
            'accessory_market_value' => $firearm_accessory_export->market_value,
            'accessory_cost' => $firearm_accessory_export->cost,
            // 'Images'=>$image,
            
            
        ];
      

        if ($firearm_accessory_export) {
            $data = new Collection([$datas]);
            return $data;
        } else {
            // If the firearm is not found, return an empty collection
            return new Collection();
        }
    }

    public function headings(): array
    {
        // Define the headings for your Excel file
        return [
            // 'ID',
            'serial_number',
            'caliber',
            'accessory_name',
            'manufacturer_name',
            'accessory_model',            
            'accessory_condition',
            'accessory_market_value',
            'accessory_cost',         
           
        ];
    }

}
