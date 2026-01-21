@extends('layouts.guru')

@section('content')
<!-- Tambahkan Custom CSS di sini atau di file CSS terpisah -->
<style>
    .student-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 15px;
        background: #fff;
        overflow: hidden;
    }

    .student-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .avatar-circle {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-size: 24px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .bg-soft-primary {
        background-color: #eef2ff;
        color: #4f46e5;
    }

    .btn-action {
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s;
    }

    .page-header {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
</style>

<div class="container-fluid px-4">

    <!-- Header Section dengan Pencarian -->
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="mb-3 mb-md-0">
            <h4 class="mb-1 fw-bold text-dark">Preview Rapor Siswa</h4>
            <p class="text-muted small mb-0">Kelola dan lihat hasil belajar siswa</p>
        </div>

        <!-- Form Pencarian (Kosmetik/Fungsional jika ingin ditambahkan backend) -->
        <div class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari nama siswa...">
            </div>
        </div>
    </div>

    <!-- Grid Siswa -->
    <div class="row g-4">
        @foreach($students as $student)
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="card shadow-sm student-card h-100">
                <div class="card-body text-center p-4">
                    <!-- Avatar Inisial (Mengambil huruf pertama nama) -->
                    <div class="avatar-circle">
                        {{ substr($student->nama, 0, 1) }}
                    </div>

                    <!-- Nama Siswa -->
                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $student->nama }}">
                        {{ $student->nama }}
                    </h6>

                    <!-- NIS Badge -->
                    <span class="badge bg-soft-primary mb-3">
                        NIS: {{ $student->nis }}
                    </span>

                    <hr class="my-3 opacity-10">

                    <!-- Tombol Aksi -->
                    <div class="d-grid">
                        <a href="{{ route('guru.rapor.show', $student->id_siswa) }}"
                            class="btn btn-outline-primary btn-sm btn-action">
                            <i class="fas fa-eye me-1"></i> Lihat Rapor
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- State Kosong (Jika tidak ada siswa) -->
    @if($students->isEmpty())
    <div class="text-center py-5">
        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 200px; opacity: 0.7">
        <h6 class="text-muted mt-3">Belum ada data siswa.</h6>
    </div>
    @endif
</div>
@endsection