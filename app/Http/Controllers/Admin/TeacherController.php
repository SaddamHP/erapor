<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with('schoolClass')->orderBy('nama_guru')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schoolClass = SchoolClass::orderBy('kelas')->get();
        
        return view('admin.teachers.create', compact('schoolClass'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_guru' => 'required',
            'email' => 'required|unique:teachers,email',
            'nip' => 'required|unique:teachers,nip',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
            'name' => $request->nama_guru,
            'email' => $request->email.'@guru.local',
            'password' => Hash::make($request->nip),
            'role' => 'guru'
        ]);

        Teacher::create([
            'user_id' => $user->id,
            'nama_guru' => $request->nama_guru,
            'email' => $request->email . '@guru.local',
            'nip' => $request->nip,
            'id_kelas' => $request->id_kelas
        ]);
        });
        
        return redirect()->route('admin.teachers.index')->with('Data guru berhasil ditambah');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact($teacher));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'nama_guru' => 'required',
            'email' => 'required|unique:teachers,email'.$teacher->user_id,
            'nip' => 'required|unique:teachers,nip'.$teacher->id_guru,
        ]);

        $teacher->user->update([
            'name' => $request->nama_guru,
            'email' => $request->email,
        ]);

        $teacher->update([
            'nama_guru' => $request->nama_guru,
            'email' => $request->email,
            'nip' => $request->nip,
            'id_kelas' => $request->id_kelas
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;

            $teacher->delete();

            if($user) {
                $user->delete();
            }
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil dihapus');
    }
}
