@extends('layouts.guru')

@section('content')
<h5 class="mb-3">Edit Tujuan Pembelajaran</h5>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('guru.learning-objectives.update', $learningObjective) }}"
            method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <select name="id_subject" class="form-control" required>
                    @foreach ($subjects as $subject)
                    <option value="{{ $subject->id_subject }}"
                        {{ $learningObjective->id_subject == $subject->id ? 'selected' : '' }}>
                        {{ $subject->mata_pelajaran }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tujuan Pembelajaran</label>
                <textarea name="tujuan_pembelajaran"
                    class="form-control"
                    rows="3"
                    required>{{ $learningObjective->tujuan_pembelajaran }}</textarea>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('guru.learning-objectives.index') }}"
                    class="btn btn-secondary btn-sm me-2">
                    Kembali
                </a>
                <button class="btn btn-success btn-sm">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection