<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Imports\StudentImport;
use Illuminate\Http\Request;
use App\Models\{
    Student,
    SchoolClass
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index()
    {
        $schoolClass = Auth::user()->teacher->schoolClass;

        $students = Student::where('id_kelas', $schoolClass->id_kelas)
            ->orderBy('nama')
            ->get();

        return view('guru.students.index', compact('students', 'schoolClass'));
    }

    public function create()
    {
        return view('guru.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'nisn' => 'required|unique:students,nisn',
            'nama' => 'required'
        ]);

        Student::create([
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'status_keluarga' => $request->status_keluarga,
            'anak_ke' => $request->anak_ke,
            'pendidikan_sebelumnya' => $request->pendidikan_sebelumnya,
            'diterima_di_kelas' => $request->diterima_di_kelas,
            'tanggal_diterima' => $request->tanggal_diterima,
            'alamat' => $request->alamat,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'telp_orangtua' => $request->telp_orangtua,
            'alamat_orangtua' => $request->alamat_orangtua,
            'nama_wali' => $request->nama_wali,
            'pekerjaan_wali' => $request->pekerjaan_wali,
            'alamat_wali' => $request->alamat_wali,
            'telp_wali' => $request->telp_wali,
            'sakit' => $request->sakit ?? 0,
            'izin' => $request->izin ?? 0,
            'alfa' => $request->alfa ?? 0,
            'id_kelas' => Auth::user()->teacher->schoolClass->id_kelas,
            'is_active' => true
        ]);

        return redirect()->route('guru.students.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(Student $student)
    {
        if ($student->id_kelas !== Auth::user()->teacher->schoolClass->id_kelas) {
            abort(403);
        }

        return view('guru.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('guru.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->all());

        return redirect()->route('guru.students.index')
            ->with('success', 'Data siswa diperbarui');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(
            new StudentImport(Auth::user()->teacher->schoolClass->id),
            $request->file('file')
        );

        return redirect()
            ->route('guru.students.index')
            ->with('success', 'Data siswa berhasil diimport');
    }

    private function authorizeStudent(Student $student)
    {
        if ($student->id_kelas !== Auth::user()->teacher->schoolClass->id_kelas) {
            abort(403, 'Akses ditolak');
        }
    }
}
