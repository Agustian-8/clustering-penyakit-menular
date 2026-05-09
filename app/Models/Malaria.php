<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Malaria extends Model
{
    protected $fillable = [
        'kabupaten_kota',
        'jumlah_puskesmas',
        'jumlah_kasus',
        'mikroskopis',
        'rapid_diagnostic_test',
        'positif_malaria',
        'pengobatan_standar'
    ];

    protected $casts = [
        'jumlah_puskesmas' => 'integer',
        'jumlah_kasus' => 'integer',
        'mikroskopis' => 'integer',
        'rapid_diagnostic_test' => 'integer',
        'positif_malaria' => 'integer',
        'pengobatan_standar' => 'integer'
    ];
}