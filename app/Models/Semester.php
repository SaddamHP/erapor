<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = [
        'semester',
        'tahun_ajaran',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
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

    public function extracurriculars() {
        return $this->hasMany(Extracurricular::class, 'id_ekskul');
    }

    public function mutations() {
        return $this->hasMany(Mutation::class, 'id_mutasi');
    }
}
