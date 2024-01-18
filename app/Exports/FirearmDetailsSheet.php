<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\GunDetail;
use Illuminate\Support\Collection;

class FirearmDetailsSheet implements FromCollection,WithTitle,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $id;
    public function __construct($ids)
    {
        $this->ids = $ids;
        // dd($this->ids);
    }

    public function collection()
    {
        // dd($this->id);

        $firearmExports = collect();
        // dd($this->id);
        $i=1;
    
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
    
           
            $datas = [
                // 'id' => $firearm_export->id,
                'id' => $i,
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
    
            // $firearmExports->push($datas);
            $firearmExports->push($datas);
                   
            // dd($firearmExports);
            $i++;
        }
    
        return $firearmExports;
    } 

    public function headings(): array
    {
        return [
            'S.No.',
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
}
