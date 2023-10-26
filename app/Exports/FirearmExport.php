<?php

namespace App\Exports;
use App\Models\GunDetail;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;

class FirearmExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // use Exportable;
    protected $record;

    public function __construct($record)
    {
        $this->record = $record;
    }
    public function collection()
    {
        dd('hello');
        $firearm_export = GunDetail::
         join('firearm_categories','firearm_categories.id','=','firearms_detail.firearm_category_id')
        ->join('firearm_menufracturers','firearm_menufracturers.id','=','firearms_detail.manufacturer_id')
        ->with('firearm_images','firearm_accessories','firearm_accessories.accessories_images','firearm_accessories.accessories_images')->where('id',$this->record->id)->first();
        dd($firearm_export);
        return $firearm_export;
    }
}
