<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Referensi perhitungan Kotawaringin
    |--------------------------------------------------------------------------
    |
    | Diambil dari file asli "DATA KALIMANTAN.xlx.xlsx" (sheet Kotawaringin
    | Timur) sesuai permintaan: atribut median, X = 100, 134 data median.
    | Profil mean/std mengikuti nilai pada file asli tersebut.
    |
    */
    'wilayah' => 'Kotawaringin',
    'x' => 100.0,
    'latitude' => -2.251473,
    'longitude' => 112.785465,
    'jumlah_data' => 134,
    'classes' => [
        'Good' => [
            'class' => 'Good',
            'keterangan' => 'Bersih',
            'count' => 82,
            'prior' => 0.6119402985074627,
            'mean' => 27.08353658536586,
            'stddev' => 9.774782808634587,
        ],
        'Moderate' => [
            'class' => 'Moderate',
            'keterangan' => 'Sedang',
            'count' => 28,
            'prior' => 0.208955223880597,
            'mean' => 304.0529680292672,
            'stddev' => 15.661354275779576,
        ],
        'Unhealthy for Sensitive Groups' => [
            'class' => 'Unhealthy for Sensitive Groups',
            'keterangan' => 'Tidak Sehat untuk Kelompok Sensitif',
            'count' => 13,
            'prior' => 0.09701492537313433,
            'mean' => 1154.9392716880013,
            'stddev' => 13.320367063194013,
        ],
        'Unhealthy' => [
            'class' => 'Unhealthy',
            'keterangan' => 'Tidak Sehat',
            'count' => 5,
            'prior' => 0.03731343283582089,
            'mean' => 172.584,
            'stddev' => 17.664436135919907,
        ],
        'Very Unhealthy' => [
            'class' => 'Very Unhealthy',
            'keterangan' => 'Sangat Tidak Sehat',
            'count' => 4,
            'prior' => 0.029850746268656716,
            'mean' => 47.56210903397998,
            'stddev' => 16.96281668827438,
        ],
        'Hazardous' => [
            'class' => 'Hazardous',
            'keterangan' => 'Berbahaya',
            'count' => 2,
            'prior' => 0.014925373134328358,
            'mean' => 575.415,
            'stddev' => 63.12500000000046,
        ],
    ],
];
