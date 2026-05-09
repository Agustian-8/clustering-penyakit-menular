<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DBD extends Model
{
    protected $fillable = [
        'kabupaten_kota',
        'jumlah_puskesmas',
        'jumlah_kasus',
        'jumlah_kematian'
    ];

    protected $casts = [
        'jumlah_puskesmas' => 'integer',
        'jumlah_kasus' => 'integer',
        'jumlah_kematian' => 'integer'
    ];
}