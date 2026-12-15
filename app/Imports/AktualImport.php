<?php

namespace App\Imports;

use App\Models\Aktual;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;

class AktualImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Aktual([
            'wilayah' => $row[0],
            'tanggal' => Carbon::parse($row[1])->format('Y-m-d'),
            'min' => $row[2],
            'max' => $row[3],
            'median' => $row[4],
            'latitude' => $row[5],
            'longitude' => $row[6],
            'tipe' => $row[7],
        ]);
    }
}
