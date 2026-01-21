@extends('layouts.admin')

@section('title', 'Edit Guru')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Edit Guru</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru"
                           value="{{ $teacher->nama_guru }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip"
                           value="{{ $teacher->nip }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email"
                           value="{{ $teacher->email }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <select name="id_kelas" class="form-select" required>
                        @foreach($schoolClass as $class)
                            <option value="{{ $class->id_kelas }}"
                                {{ $teacher->id_kelas == $class->id_kelas ? 'selected' : '' }}>
                                {{ $class->kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary me-2">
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
