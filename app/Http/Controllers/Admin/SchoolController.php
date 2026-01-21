<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $school = School::first();
        return view('admin.schools.index', compact('school'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(School::exists()) {
            return redirect()->route('admin.schools.index')->with('error', 'Data sekolah sudah ada');
        }

        return view('admin.schools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(School::exists()) {
            return back()->with('error', 'Data sekolah sudah ada');
        }

       $validated = $request->validate([
            'nama_sekolah' => 'required',
            'npsn' => 'nullable',
            'nss' => 'nullable',
            'alamat' => 'required|string',
            'kode_pos' => 'nullable',
            'kelurahan' => 'nullable',
            'kecamatan' => 'nullable',
            'kota' => 'required',
            'website' => 'nullable',
            'email' => 'nullable',
            'kepala_sekolah' => 'required',
            'nip_kepala_sekolah' => 'required',
       ]);

       School::create($validated);

       return redirect()->route('admin.schools.index')->with('success', 'Sekolah berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(School $school)
    {
        return view('admin.schools.show', compact('school'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(School $school)
    {
        return view('admin.schools.edit', compact('school'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, School $school)
    {
         $validated = $request->validate([
            'nama_sekolah' => 'required',
            'npsn' => 'nullable',
            'nss' => 'nullable',
            'alamat' => 'required|string',
            'kode_pos' => 'nullable',
            'kelurahan' => 'nullable',
            'kecamatan' => 'nullable',
            'kota' => 'required',
            'website' => 'nullable',
            'email' => 'nullable',
            'kepala_sekolah' => 'required',
            'nip_kepala_sekolah' => 'required',
       ]);

       $school->update($validated);

       return redirect()->route('admin.schools.index')->with('success', 'Data sekolah berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(School $school)
    {
        abort(403);
    }
}
