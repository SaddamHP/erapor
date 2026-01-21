<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Semester;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('id')->get();

        return view('admin.semesters.index', compact('semesters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.semesters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required',
            'is_active' => 'nullable|boolean',
        ]);

        if($request->is_active) {
            Semester::where('is_active', true)->update(['is_active' => false]);
        }

        Semester::create([
            'semester' => $validated['semester'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'is_active' => $request->is_active ? true : false,
        ]);

        return redirect()->route('admin.semesters.index')->with('success', 'Semester berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Semester $semester)
    {
        return view('admin.semesters.edit', compact('semester'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Semester $semester)
    {
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required',
            'is_active' => 'nullable|boolean',
        ]);

        if($request->is_active) {
            Semester::where('id', '!=', $semester->id)->update(['is_active' => false]);
        }

        $semester->update([
            'semester' => $validated['semester'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'is_active' => $request->is_active ? true : false,
        ]);

        return redirect()->route('admin.semesters.index')->with('success', 'Semester berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Semester $semester)
    {
        if($semester->is_active) {
            return back()->with('error', 'Semester aktif tidak boleh dihapus');
        }

        $semester->delete();

        return redirect()->route('admin.semesters.index')->with('success', 'Semester berhasil dihapus');
    }
}
