@extends('layouts.admin')

@section('title', 'Tambah Kelas')
    @section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5>Tambah Kelas</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.classes.store') }}" method="post">
                    @csrf
                    <div class="mb-3">
                    <label class="form-label">Nama Kelas</label>
                    <input type="text" name="kelas"
                           class="form-control @error('kelas') is-invalid @enderror"
                           value="{{ old('kelas') }}" required>
                    @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan"
                           class="form-control @error('jurusan') is-invalid @enderror"
                           value="{{ old('jurusan') }}" required>
                    @error('jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat</label>
                    <select name="tingkat"
                            class="form-select @error('tingkat') is-invalid @enderror" required>
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="1" {{ old('tingkat') == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('tingkat') == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('tingkat') == '3' ? 'selected' : '' }}>3</option>
                    </select>
                    @error('tingkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary me-2">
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