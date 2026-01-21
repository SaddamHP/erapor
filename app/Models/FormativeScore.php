<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormativeScore extends Model
{
    protected $primaryKey = 'id_formatif';

    protected $fillable = [
        'id_siswa',
        'id_tp',
        'id_subject',
        'semester_id',
        'nilai'
    ];

    public function student() {
        return $this->belongsTo(Student::class, 'id_siswa');
    }

    public function learningObjective() {
        return $this->belongsTo(LearningObjective::class, 'id_tp');
    }

    public function subject() {
        return $this->belongsTo(Subject::class, 'id_subject');
    }

    public function semester() {
        return $this->belongsTo(Semester::class);
    }
}
