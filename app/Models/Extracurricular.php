<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $primaryKey = 'id_ekskul';

    protected $fillable = [
        'id_siswa',
        'semester_id',
        'nama_kegiatan',
        'predikat'
    ];

    public function student() {
        return $this->belongsTo(Student::class, 'id_siswa');
    }

    public function semester() {
        return $this->belongsTo(Semester::class);
    }
}
