<?php

namespace App\Exports;
use App\Models\GunDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FirearmExport implements FromCollection ,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // use Exportable;
    

    public function __construct($id)
    {
        $this->id = $id;
    }
    public function collection()
    {
        // dd($this->id);
        $firearm_export = GunDetail::where('firearms_detail.id', $this->id)->where('firearms_detail.deleted_at',0)
        ->with('firearm_categories','firearm_manufacturers','firearm_images','firearm_accessories','firearm_accessories.accessories_images','firearm_accessories.accessories_images','user')->select('firearms_detail.id','firearms_detail.user_id','firearms_detail.firearm_name','firearms_detail.firearm_category_id','firearms_detail.model_name','firearms_detail.serial_number','firearms_detail.manufacturer_id','firearms_detail.firearm_condition','firearms_detail.firearm_market_value','firearms_detail.firearm_cost')  
        ->first();
        // dd($firearm_export->firearm_manufacturers->manufacturer_name);
        $data = [
            'User Id' => $firearm_export->user->user_name,
            'Firearm Name' => $firearm_export->firearm_name,
            'Category Name' => $firearm_export->category_name,
            'Model' => $firearm_export->model_name, 
            'Serial Number' => $firearm_export->serial_number, 
            'Manufacturer Name' => $firearm_export->manufacturer_name,
        ];
        // dd($firearm_export);
        if ($firearm_export) {
            $data = new Collection([$firearm_export]);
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
            'ID',
            'user_id',
            'Firearm Name',
            'Category Name',
            'Model',
            'serial number',
            'Manufacturer Name',
            'Condition',
            'Market Value',
            'Cost',   
            
                    
        ];
    }

   
}
