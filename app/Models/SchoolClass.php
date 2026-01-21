<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'kelas',
        'jurusan',
        'tingkat'
    ];

    public function teachers() {
        return $this->hasMany(Teacher::class, 'id_guru');
    }

    public function students() {
        return $this->hasMany(Student::class, 'id_siswa');
    }
}
