@extends('layouts.admin')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Tambah Mata Pelajaran</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran"
                           class="form-control @error('mata_pelajaran') is-invalid @enderror"
                           value="{{ old('mata_pelajaran') }}" required>
                    @error('mata_pelajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat</label>
                    <select name="tingkat"
                            class="form-select @error('tingkat') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="1" {{ old('tingkat') == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('tingkat') == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('tingkat') == '3' ? 'selected' : '' }}>3</option>
                    </select>
                    @error('tingkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
