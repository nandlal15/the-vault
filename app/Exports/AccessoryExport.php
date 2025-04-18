<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use App\Models\FirearmAccessory;



class AccessoryExport implements FromCollection, WithHeadings, WithTitle
{  

    private $ids;

    public function __construct($id)
    {
        $this->ids = $id;
        
    }    

    public function collection()
    {
    $firearm_accessory_exports = [];
        // dd($this->ids);
        $i=1;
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
            // dd($firearm_accessory_exports);

        if ($firearm_accessory_export) {
            $baseURL = env('APP_URL');
            $image = '';

            if ($firearm_accessory_export->accessories_images !== '' && $firearm_accessory_export->accessories_images !== null) {
                $image = $firearm_accessory_export->accessories_images->pluck('image')->map(function ($imagePath) use ($baseURL) {
                    return $baseURL . $imagePath;
                })->implode(',');
            }

            $datas = [
                'serial_number' => $firearm_accessory_export->firearm->serial_number,
                'caliber' => $firearm_accessory_export->firearm->firearm_name,
                'accessory_name' => $firearm_accessory_export->name,
                'manufacturer_name' => $firearm_accessory_export->accessories_menufracturers->manufacturer_name,
                'accessory_model' => $firearm_accessory_export->model_name,            
                'accessory_condition' => $firearm_accessory_export->accessory_condition,
                'accessory_market_value' => $firearm_accessory_export->market_value,
                'accessory_cost' => $firearm_accessory_export->cost,
            ];

            $firearm_accessory_exports[] = $datas;
            $i++;
        }
    }

    return collect($firearm_accessory_exports);
    }

    public function headings(): array
    {
        return [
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

    public function title(): string
    {
        return 'Firearm Accessories';
    }
}
