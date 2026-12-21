<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perhitungan extends Model
{
    use HasFactory;

    protected $table = 'perhitungan';

    protected $fillable = [
        'wilayah',
        'tanggal_awal',
        'tanggal_akhir',
        'aqi',
        'latitude',
        'longitude',
        'keterangan',
        'nb_class',
        'nb_probability',
        'jumlah_data',
        'nb_detail',
    ];

    protected $casts = [
        'tanggal_awal' => 'date',
        'tanggal_akhir' => 'date',
        'nb_detail' => 'array',
    ];

}
