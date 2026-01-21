@extends('layouts.guru')

@section('content')
<h4 class="mb-3">
    Rekap Nilai - {{ $subject->mata_pelajaran }}
</h4>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Siswa</th>
                    <th>Formatif</th>
                    <th>Sumatif</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekap as $i => $row)
                <tr>
                    <td>
                        <span class="badge bg-success">
                            {{ $i + 1 }}
                        </span>
                    </td>
                    <td>{{ $row['student']->nama }}</td>
                    <td>{{ $row['formatif'] }}</td>
                    <td>{{ $row['sumatif'] }}</td>
                    <td class="fw-bold">
                        {{ $row['nilai_akhir'] }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
