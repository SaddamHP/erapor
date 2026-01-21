<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'id_kelas', 'nis', 'nisn', 'nama', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'status_keluarga',
        'anak_ke', 'pendidikan_sebelumnya', 'diterima_di_kelas',
        'tanggal_diterima', 'alamat', 'nama_ayah', 'nama_ibu', 'pekerjaan_ayah',
        'pekerjaan_ibu', 'telp_orangtua', 'nama_wali', 'pekerjaan_wali',
        'alamat_wali', 'telp_wali', 'sakit', 'izin', 'alfa'
    ];

    public function schoolClass() {
        return $this->belongsTo(SchoolClass::class, 'id_kelas');
    }

    public function formativeScores() {
        return $this->hasMany(FormativeScore::class, 'id_formatif');
    }

    public function summativeScores() {
        return $this->hasMany(SummativeScore::class, 'id_sumatif');
    }

    public function extracurriculars() {
        return $this->hasMany(Extracurricular::class, 'id_ekskul');
    }

    public function mutations() {
        return $this->hasMany(Mutation::class, 'id_mutasi');
    }
}
