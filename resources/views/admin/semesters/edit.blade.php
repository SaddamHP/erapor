@extends('layouts.admin')

@section('title', 'Edit Semester')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Edit Semester</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.semesters.update', $semester) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select" required>
                        <option value="Ganjil" {{ $semester->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ $semester->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text"
                           name="tahun_ajaran"
                           class="form-control"
                           value="{{ $semester->tahun_ajaran }}"
                           required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           id="aktif"
                           {{ $semester->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="aktif">
                        Jadikan Semester Aktif
                    </label>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button class="btn btn-success">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
