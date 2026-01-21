@extends('layouts.admin')

@section('title', 'Tambah Semester')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Tambah Semester</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.semesters.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Semester</label>
                    <select name="semester" class="form-select" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran"
                           class="form-control"
                           placeholder="ex. 2024/2025"
                           required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           id="aktif">
                    <label class="form-check-label" for="aktif">
                        Jadikan Semester Aktif
                    </label>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
