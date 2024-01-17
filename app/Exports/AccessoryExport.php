<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use App\Models\FirearmAccessory;



class AccessoryExport implements FromCollection, WithHeadings, WithTitle
{  

    private $ids;

    public function __construct($ids)
    {
        $this->ids = $ids;
        
    }

    // public function collection()
    // {
    //     $firearm_accessory_export = collect();
    
        
    //     foreach ($this->ids as $id) {
    //         // dd($id);
    //         $firearm_accessory_export = FirearmAccessory::where('firearm_accessories.firearm_id', $id)->where('firearm_accessories.deleted_at',0)
    //         ->with('accessories_images','accessories_menufracturers','user','firearm')        
    //         ->select('firearm_accessories.id','firearm_accessories.user_id','firearm_accessories.name','firearm_accessories.firearm_id','firearm_accessories.model_name','firearm_accessories.manufacturer_id','firearm_accessories.accessory_condition','firearm_accessories.market_value','firearm_accessories.cost')  
    //         ->get();    
           
    //         $baseURL= env('APP_URL');
    //         $image = '';
    //         if($firearm_accessory_export->accessories_images !== '' && $firearm_accessory_export->accessories_images !== null){
    //             $image = $firearm_accessory_export->accessories_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
    //                 return $baseURL . $imagePath;
    //             })->implode(',');   
    //         }
            
    
           
    //         // dd($firearm_accessory_export);
    //         $datas = [
    //             'id'=>$firearm_accessory_export->id,
    //             'User Id' => $firearm_accessory_export->user->user_name,
    //             'Firearm Name' => $firearm_accessory_export->firearm->firearm_name,
    //             'Accessory Name' => $firearm_accessory_export->name,
    //             'Manufacturer Name' => $firearm_accessory_export->accessories_menufracturers->manufacturer_name,
    //             'Model' => $firearm_accessory_export->model_name,            
    //             'Condition' => $firearm_accessory_export->accessory_condition,
    //             'Market Value' => $firearm_accessory_export->market_value,
    //             'Cost' => $firearm_accessory_export->cost,
    //             'Images'=>$image,            
            
    //         ];
    
    //         $firearm_accessory_export->push($datas);
    //         // $firearmExports->push(['firearm_accessories' => $firearm_accessories,]);
                     
    //     }
    
    //     return $firearm_accessory_export;
    // }    

    public function collection()
{
    $firearm_accessory_exports = [];

    foreach ($this->ids as $id) {
        $firearm_accessory_export = FirearmAccessory::where('firearm_accessories.firearm_id', $id)
            ->where('firearm_accessories.deleted_at', 0)
            ->with('accessories_images', 'accessories_menufracturers', 'user', 'firearm')
            ->select(
                'firearm_accessories.id',
                'firearm_accessories.user_id',
                'firearm_accessories.name',
                'firearm_accessories.firearm_id',
                'firearm_accessories.model_name',
                'firearm_accessories.manufacturer_id',
                'firearm_accessories.accessory_condition',
                'firearm_accessories.market_value',
                'firearm_accessories.cost'
            )
            ->first();

        if ($firearm_accessory_export) {
            $baseURL = env('APP_URL');
            $image = '';

            if ($firearm_accessory_export->accessories_images !== '' && $firearm_accessory_export->accessories_images !== null) {
                $image = $firearm_accessory_export->accessories_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
                    return $baseURL . $imagePath;
                })->implode(',');
            }

            $datas = [
                'id' => $firearm_accessory_export->id,
                'User Id' => $firearm_accessory_export->user->user_name,
                'Firearm Name' => $firearm_accessory_export->firearm->firearm_name,
                'Accessory Name' => $firearm_accessory_export->name,
                'Manufacturer Name' => $firearm_accessory_export->accessories_menufracturers->manufacturer_name,
                'Model' => $firearm_accessory_export->model_name,
                'Condition' => $firearm_accessory_export->accessory_condition,
                'Market Value' => $firearm_accessory_export->market_value,
                'Cost' => $firearm_accessory_export->cost,
                'Images' => $image,
            ];

            $firearm_accessory_exports[] = $datas;
        }
    }

    return collect($firearm_accessory_exports);
}

    public function headings(): array
    {
        return [
            'ID',
            'User Name',
            'Firearm Name',
            'Accessory Name',
            'Manufacturer Name',
            'Model',            
            'Condition',
            'Market Value',
            'Cost',          
            'Images'           
        ];
    }

    public function title(): string
    {
        return 'Firearm Accessories';
    }
}
