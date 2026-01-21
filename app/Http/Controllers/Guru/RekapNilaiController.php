<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    Subject,
    SummativeScore,
    FormativeScore,
    Student,
    Semester
};
use Illuminate\Http\Request;

class RekapNilaiController extends Controller
{
    public function index()
    {
    $teacher = Auth::user()->teacher;
    $tingkat = $teacher->schoolClass->tingkat;

    $subjects = Subject::where('tingkat', $tingkat)->get();

    return view('guru.rekap.index', compact('subjects'));
    }

    public function show(Subject $subject)
    {
        $teacher = Auth::user()->teacher;
        $kelasId = $teacher->schoolClass->id_kelas;
        $semester = Semester::where('is_active', true)->first();

        $students = Student::where('id_kelas', $kelasId)->get();

        $rekap = [];

        foreach ($students as $student) {
            $avgFormatif = FormativeScore::where('id_siswa', $student->id_siswa)->whereHas('learningObjective', function ($q) use ($subject, $semester) {
                $q->where('id_subject', $subject->id_subject)->where('semester_id', $semester->id);
            })->avg('nilai') ?? 0;

            $avgSumatif = SummativeScore::where('id_siswa', $student->id_siswa)->whereHas('learningObjective', function ($q) use ($subject, $semester) {
                $q->where('id_subject', $subject->id_subject)->where('semester_id', $semester->id);
            })->avg('nilai') ?? 0;

            $nilaiAkhir = ($avgFormatif * 0.4) + ($avgSumatif * 0.6);

            $rekap[] = [
                'student' => $student,
                'formatif' => round($avgFormatif, 2),
                'sumatif' => round($avgSumatif, 2),
                'nilai_akhir' => round($nilaiAkhir, 2),
            ];
        }

        $rekap = collect($rekap)->sortByDesc('nilai_akhir')->values();

        return view('guru.rekap.show', compact('rekap', 'subject'));
    }
}
