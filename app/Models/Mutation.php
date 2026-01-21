<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutation extends Model
{
    protected $primaryKey = 'id_mutasi';

    protected $fillable = [
        'id_siswa',
        'dari_kelas',
        'alasan',
        'semester_id'
    ];

    public function student() {
        return $this->belongsTo(Student::class, 'id_siswa');
    }

    public function semester() {
        return $this->belongsTo(Semester::class);
    }
}
