@extends('layouts.admin')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Edit Mata Pelajaran</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran"
                           class="form-control"
                           value="{{ old('mata_pelajaran', $subject->mata_pelajaran) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat</label>
                    <select name="tingkat" class="form-select" required>
                        <option value="1" {{ $subject->tingkat == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ $subject->tingkat == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ $subject->tingkat == '3' ? 'selected' : '' }}>3</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary me-2">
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
