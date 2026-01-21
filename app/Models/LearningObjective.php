<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningObjective extends Model
{
    protected $primaryKey = 'id_tp';

    protected $fillable = [
        'id_subject',
        'semester_id',
        'tujuan_pembelajaran'
    ];

    public function subject() {
        return $this->belongsTo(Subject::class, 'id_subject');
    }

    public function Semester() {
        return $this->belongsTo(Semester::class);
    }

    public function formativeScores() {
        return $this->hasMany(FormativeScore::class, 'id_formatif');
    }

    public function summativeScores() {
        return $this->hasMany(SummativeScore::class, 'id_sumatif');
    }
}
