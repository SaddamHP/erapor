@extends('layouts.admin')

@section('title', 'Edit Kelas')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Edit Kelas</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.classes.update', $schoolClass) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kelas</label>
                    <input type="text" name="kelas"
                           class="form-control"
                           value="{{ old('kelas', $schoolClass->kelas) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan"
                           class="form-control"
                           value="{{ old('jurusan', $schoolClass->jurusan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat</label>
                    <select name="tingkat" class="form-select" required>
                        <option value="1" {{ $schoolClass->tingkat == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ $schoolClass->tingkat == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ $schoolClass->tingkat == '3' ? 'selected' : '' }}>3</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
