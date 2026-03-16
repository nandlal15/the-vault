<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FirearmExport implements WithMultipleSheets
{
    use Exportable;
    private $ids;

    public function __construct($ids)
    {
        $this->ids = $ids;
    }

    public function sheets(): array
    {
        $sheets = [];

        // foreach ($this->ids as $id) {
            $firearmDetailsSheet = new FirearmDetailsSheet( $this->ids);
            $accessoryExport = new AccessoryExport( $this->ids);

            $sheets['Firearm Details'] = $firearmDetailsSheet;
            $sheets['Accessory Export'] = $accessoryExport;
        // }

        return $sheets;
    }
}

