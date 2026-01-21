<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{
    Student,
    Subject,
    Semester,
    FormativeScore,
    SummativeScore,
    School
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function index() {
        $schoolClass = Auth::user()->teacher->schoolClass;

        $students = Student::where('id_kelas', $schoolClass->id_kelas)->orderBy('nama')->get();

        return view('guru.rapor.index', compact('students'));
    }

    public function show(Student $student) {
        $teacher = Auth::user()->teacher;
        $kelas = $teacher->schoolClass;
        $semester = Semester::where('is_active', true)->first();
        $school = School::first();

        $subjects = Subject::where('tingkat', $kelas->tingkat)->get();

        $nilai = [];

        foreach ($subjects as $subject) {

            $nilaiFormatif = FormativeScore::where('id_siswa', $student->id_siswa)
                ->whereHas('learningObjective', function ($q) use ($subject, $semester) {
                    $q->where('id_subject', $subject->id_subject)
                    ->where('semester_id', $semester->id);
                })
                ->avg('nilai');

            $nilaiSumatif = SummativeScore::where('id_siswa', $student->id_siswa)
                ->whereHas('learningObjective', function ($q) use ($subject, $semester) {
                    $q->where('id_subject', $subject->id_subject)
                    ->where('semester_id', $semester->id);
                })
                ->avg('nilai');

            $nilaiAkhir = round(($nilaiFormatif + $nilaiSumatif) / 2);

            $nilai[] = [
                'mata_pelajaran' => $subject->mata_pelajaran,
                'nilai_akhir'    => $nilaiAkhir,
                'predikat'       => $this->predikat($nilaiAkhir),
                'deskripsi'      => $this->deskripsi($subject->mata_pelajaran, $nilaiAkhir),
            ];
        }


        return view('guru.rapor.show', compact('student', 'kelas', 'semester', 'school', 'nilai'));
    }

    private function predikat($nilai) {
        return match(true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default => 'D (Kurang)',
        };
    }

    private function deskripsi($subject, $nilai) {
        return match(true) {
            $nilai >= 90 => "Menunjukkan penguasaan sangat baik dalam mata pelajaran {$subject}, mampu memahami konsep dan menerapkannya secara mandiri dan konsisten.",
            $nilai >= 80 => "Menunjukkan penguasaan baik dalam mata pelajaran {$subject}, memahami konsep dengan cukup baik dan mampu menyelesaikan tugas dengan benar.",
            $nilai >= 70 => "Menunjukkan penguasaan cukup dalam mata pelajaran {$subject}, namun masih perlu peningkatan pemahaman dan latihan lanjutan.",
            default => "Perlu bimbingan lebih lanjut dalam mata pelajaran {$subject} agar dapat memahami konsep dasar dengan lebih baik.",
        };
    }
}
