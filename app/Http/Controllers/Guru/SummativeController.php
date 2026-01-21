<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{
    Subject,
    Student,
    LearningObjective,
    Semester,
    SummativeScore
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SummativeController extends Controller
{
    public function index()
{
    $teacher = Auth::user()->teacher;
    $tingkat = $teacher->schoolClass->tingkat;

    $subjects = Subject::where('tingkat', $tingkat)->get();

    return view('guru.sumatif.index', compact('subjects'));
}

public function students(Subject $subject)
{
    $schoolClass = Auth::user()->teacher;

    $students = Student::where('id_kelas', $schoolClass->id_kelas)->get();

    $semester = Semester::where('is_active', true)->first();

    $learningObjectives = LearningObjective::where([
        'id_subject' => $subject->id_subject,
        'semester_id' => $semester->id
    ])->get();

    return view('guru.sumatif.students', compact(
        'students','subject','learningObjectives','semester'
    ));
}

public function store(Request $request)
{
    $request->validate([
        'id_siswa' => 'required',
        'id_subject' => 'required',
        'semester_id' => 'required',
        'nilai' => 'required|array'
    ]);

     foreach ($request->nilai as $tpId => $nilai) {
        SummativeScore::updateOrCreate(
            [
                'id_siswa'    => $request->id_siswa,
                'id_subject'  => $request->id_subject,
                'id_tp'       => $tpId,
                'semester_id' => $request->semester_id
            ],
            [
                'nilai' => $nilai
            ]
        );
    }

    return back()->with('success','Nilai sumatif berhasil disimpan');
}
}
