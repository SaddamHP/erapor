<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $primaryKey = 'id_sekolah';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'nss',
        'alamat',
        'kode_pos',
        'kelurahan',
        'kecamatan',
        'kota',
        'website',
        'email',
        'kepala_sekolah',
        'nip_kepala_sekolah'
    ];
}
