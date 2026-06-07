<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masjid extends Model
{
    protected $table = 'masjid';

    protected $fillable = [
        'nama',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'jumlah_lantai',
        'kapasitas_jamaah',
        'tempat_parkir',
        'kamar_mandi',
        'kebersihan_km',
        'tempat_wudhu',
        'mukena',
        'alquran',
        'sound_system',
        'ac_kipas',
        'foto',
        'keterangan',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'tempat_parkir' => 'boolean',
        'kamar_mandi'   => 'boolean',
        'tempat_wudhu'  => 'boolean',
        'mukena'        => 'boolean',
        'alquran'       => 'boolean',
        'sound_system'  => 'boolean',
        'latitude'      => 'float',
        'longitude'     => 'float',
    ];
}