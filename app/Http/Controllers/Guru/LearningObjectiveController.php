<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{
    LearningObjective,
    Subject,
    Semester
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningObjectiveController extends Controller
{
    public function index() {
        $teacher = Auth::user()->teacher;
        $tingkat = $teacher->schoolClass->tingkat;
        $subjects = Subject::where('tingkat', $tingkat)->get();
        $semester = Semester::where('is_active', true)->firstOrFail();

        $learningObjectives = LearningObjective::with('subject')->where('semester_id', $semester->id)->whereHas('subject', function ($q) use ($tingkat) {
            $q->where('tingkat', $tingkat);
        })->get();

        return view('guru.learning-objectives.index', compact('learningObjectives', 'semester'));
    }

    public function create() {
        $teacher = Auth::user()->teacher;
        $tingkat = $teacher->schoolClass->tingkat;

        $subjects = Subject::where('tingkat', $tingkat)->get();
        $semester = Semester::where('is_active', true)->firstOrFail();

        return view('guru.learning-objectives.create', compact('subjects', 'semester'));
    }

    public function store(Request $request) {
        $request->validate([
            'id_subject' => 'required|exists:subjects,id_subject',
            'tujuan_pembelajaran' => 'required'
        ]);

        $semester = Semester::where('is_active', true)->firstOrFail();

        LearningObjective::create([
            'id_subject' => $request->id_subject,
            'semester_id' => $semester->id,
            'tujuan_pembelajaran' => $request->tujuan_pembelajaran
        ]);

        return redirect()->route('guru.learning-objectives.index')->with('success', 'TP berhasil ditambahkan');
    }

    public function edit(LearningObjective $learningObjective) {
        $teacher = Auth::user()->teacher;
        $tingkat = $teacher->schoolClass->tingkat;

        $subjects = Subject::where('tingkat', $tingkat)->get();

        return view('guru.learning-objectives.edit', compact('learningObjective', 'subjects'));
    }

    public function update(Request $request, LearningObjective $learningObjective) {
        $request->validate([
            'id_subject' => 'required|exists:subjects,id_subject',
            'tujuan_pembelajaran' => 'required'
        ]);

        $learningObjective->update([
            'id_subject' => $request->id_subject,
            'tujuan_pembelajaran' => $request->tujuan_pembelajaran
        ]);

        return redirect()->route('guru.learning-objectives.index')->with('success', 'TP berhasil diperbarui');
    }

    public function destroy(LearningObjective $learningObjective) {
        $learningObjective->delete();

        return redirect()->route('guru.learning-objectives.index')->with('success', 'TP berhasil dihapus');
    }
}
