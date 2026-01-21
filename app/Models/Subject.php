<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $primaryKey = 'id_subject';

    protected $fillable = [
        'mata_pelajaran',
        'tingkat'
    ];

    public function learningObjectives() {
        return $this->hasMany(LearningObjective::class, 'id_tp');
    }

    public function formativeScores() {
        return $this->hasMany(FormativeScore::class, 'id_formatif');
    }

    public function summativeScores() {
        return $this->hasMany(SummativeScore::class, 'id_sumatif');
    }
}
