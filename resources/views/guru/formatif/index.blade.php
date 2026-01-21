@extends('layouts.guru')

@section('content')
<style>
    /* 1. Card Styling */
    .course-card {
        border: none;
        border-radius: 16px;
        background: #fff;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .course-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    /* 2. Card Header (Color Area) */
    .course-header {
        height: 100px;
        position: relative;
        padding: 20px;
    }

    /* Pola background abstrak tipis */
    .course-header::after {
        content: '\f5d2';
        /* Icon atom/shapes */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        right: -10px;
        bottom: -20px;
        font-size: 6rem;
        opacity: 0.15;
        transform: rotate(-15deg);
    }

    /* 3. Icon/Initial Box */
    .course-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        background: #fff;
        position: absolute;
        bottom: -30px;
        left: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.5rem;
        z-index: 2;
    }

    /* 4. Card Body */
    .course-body {
        padding: 40px 20px 20px 20px;
        /* Padding top besar karena ada icon box */
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .subject-title {
        font-weight: 700;
        color: #2d3748;
        font-size: 1.1rem;
        margin-bottom: 5px;
        line-height: 1.4;
    }

    .subject-meta {
        font-size: 0.85rem;
        color: #718096;
        margin-bottom: 20px;
    }

    /* 5. Variasi Warna Gradient */
    .theme-blue {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: #007bff;
    }

    .theme-purple {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #6f42c1;
    }

    .theme-green {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: #28a745;
    }

    .theme-orange {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: #fd7e14;
    }

    /* 6. Button */
    .btn-course {
        margin-top: auto;
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        width: 100%;
        transition: all 0.2s;
    }

    .btn-course:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }
</style>

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-end mb-5">
    <div>
        <h4 class="fw-bold mb-1">Nilai Asesmen Formatif</h4>
        <p class="text-muted small mb-0">Pilih mata pelajaran untuk menginput nilai proses pembelajaran.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('guru.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Formatif</li>
        </ol>
    </nav>
</div>

<!-- Grid Mata Pelajaran -->
<div class="row g-4">
    @forelse($subjects as $subject)
    @php
    // Logika Warna Random / Berurutan
    $themes = ['theme-blue', 'theme-purple', 'theme-green', 'theme-orange'];
    $currentTheme = $themes[$loop->index % 4];

    // Ambil Inisial Mapel (Misal: "Matematika" -> "MTK" atau "M")
    // Jika nama panjang, ambil 2 huruf pertama, jika pendek ambil 1
    $initial = strtoupper(substr($subject->mata_pelajaran, 0, 2));
    @endphp

    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card course-card shadow-sm">

            <!-- Header Berwarna -->
            <div class="course-header {{ $currentTheme }}">
                <!-- Kotak Inisial Putih -->
                <div class="course-icon-box text-{{ explode('-', $currentTheme)[1] }}">
                    {{ $initial }}
                </div>
            </div>

            <!-- Konten -->
            <div class="course-body">
                <!-- Judul Mapel -->
                <h5 class="subject-title text-truncate" title="{{ $subject->mata_pelajaran }}">
                    {{ $subject->mata_pelajaran }}
                </h5>

                <!-- Metadata (Contoh: Kelas & Tahun) -->
                <div class="subject-meta">
                    <i class="fas fa-layer-group me-1"></i> Kelas {{ $subject->tingkat ?? 'Umum' }}
                    <span class="mx-1">•</span>
                    <span class="badge bg-light text-secondary border">Aktif</span>
                </div>

                <!-- Tombol Aksi -->
                <a href="{{ route('guru.formatif.students', $subject->id_subject) }}"
                    class="btn btn-outline-{{ explode('-', $currentTheme)[1] }} btn-course">
                    Input Nilai <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    @empty
    <!-- Empty State (Jika Guru belum ada mapel) -->
    <div class="col-12">
        <div class="text-center py-5">
            <div class="mb-3 opacity-25">
                <i class="fas fa-book-open fa-5x"></i>
            </div>
            <h5 class="fw-bold text-secondary">Tidak ada mata pelajaran</h5>
            <p class="text-muted">Anda belum ditugaskan pada mata pelajaran apapun.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection