<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;


class FirearmDetailsSheet implements FromCollection,WithTitle,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $firearmDetails;

    public function __construct($firearmDetails)
    {
        $this->firearmDetails = $firearmDetails;
        // dd($this->firearmDetails);
    }

    public function collection()
    {
        dd('hello');
        return collect([$this->firearmDetails]);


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
            // 'Firearm Accessory'
        ];
    }

    public function title(): string
    {
        return 'Firearm Details';
    }
}
