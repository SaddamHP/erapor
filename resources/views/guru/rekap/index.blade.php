@extends('layouts.guru')

@section('content')
<h4 class="mb-3">Rekap Nilai & Peringkat</h4>

<div class="row g-4">
    @foreach($subjects as $subject)
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h6>{{ $subject->mata_pelajaran }}</h6>
                <a href="{{ route('guru.rekap.show', $subject->id_subject) }}"
                   class="btn btn-primary btn-sm mt-2">
                    Lihat Rekap
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
