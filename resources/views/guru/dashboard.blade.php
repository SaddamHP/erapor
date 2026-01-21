@extends('layouts.guru')

@section('content')
<style>
    /* 1. Hero Banner untuk Konteks Kelas */
    .hero-context {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        /* Warna Teal/Emerald */
        border-radius: 16px;
        padding: 30px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(20, 184, 166, 0.2);
        margin-bottom: 30px;
    }

    .hero-pattern {
        position: absolute;
        right: -20px;
        bottom: -30px;
        font-size: 8rem;
        opacity: 0.1;
        transform: rotate(-15deg);
        color: white;
    }

    .class-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 8px 16px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: 0.95rem;
    }

    /* 2. Menu Cards */
    .menu-card {
        border: none;
        border-radius: 16px;
        background: #fff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        position: relative;
        overflow: hidden;
        border-bottom: 4px solid transparent;
        /* Garis warna di bawah */
    }

    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }

    .menu-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }

    .card-title {
        font-weight: 700;
        color: #334155;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .card-desc {
        color: #64748b;
        font-size: 0.85rem;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .btn-arrow {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .menu-card:hover .btn-arrow {
        transform: translateX(5px);
    }

    /* Warna Aksen untuk setiap kartu */
    .accent-blue {
        color: #3b82f6;
        background: #eff6ff;
        border-color: #3b82f6;
    }

    .accent-indigo {
        color: #6366f1;
        background: #eef2ff;
        border-color: #6366f1;
    }

    .accent-purple {
        color: #8b5cf6;
        background: #f5f3ff;
        border-color: #8b5cf6;
    }

    .accent-pink {
        color: #ec4899;
        background: #fdf2f8;
        border-color: #ec4899;
    }

    .accent-teal {
        color: #14b8a6;
        background: #f0fdfa;
        border-color: #14b8a6;
    }
</style>

<!-- HERO SECTION: Info Kelas & Semester -->
<div class="hero-context">
    <i class="fas fa-chalkboard-teacher hero-pattern"></i>

    <div class="d-flex justify-content-between align-items-end position-relative z-1">
        <div>
            <h4 class="fw-light mb-1 text-white opacity-75">Selamat Datang, Bapak/Ibu Guru</h4>
            <h2 class="fw-bold mb-3">Dashboard Walikelas</h2>

            <div class="d-flex flex-wrap gap-2">
                <div class="class-badge">
                    <i class="fas fa-users"></i>
                    Kelas: {{ $schoolClass->kelas ?? 'Belum Diatur' }}
                </div>
                <div class="class-badge">
                    <i class="far fa-calendar-check"></i>
                    Semester: {{ $semester?->semester ?? '-' }} {{ $semester?->tahun_ajaran ?? '' }}
                </div>
            </div>
        </div>

        <!-- Hiasan tanggal (Opsional) -->
        <div class="d-none d-md-block text-end">
            <h1 class="display-4 fw-bold mb-0">{{ date('d') }}</h1>
            <span class="text-uppercase letter-spacing-2">{{ date('F Y') }}</span>
        </div>
    </div>
</div>

<!-- MENU GRID -->
<div class="row g-4">
    @php
    $menus = [
    [
    'title' => 'Tujuan Pembelajaran',
    'route' => 'guru.learning-objectives.index',
    'icon' => 'fa-bullseye',
    'desc' => 'Atur target capaian pembelajaran siswa.',
    'style' => 'accent-blue'
    ],
    [
    'title' => 'Data Siswa',
    'route' => 'guru.students.index',
    'icon' => 'fa-user-graduate',
    'desc' => 'Kelola daftar siswa dalam rombongan belajar.',
    'style' => 'accent-indigo'
    ],
    [
    'title' => 'Nilai Formatif',
    'route' => 'guru.formatif.index',
    'icon' => 'fa-clipboard-list',
    'desc' => 'Input penilaian proses dan harian siswa.',
    'style' => 'accent-purple'
    ],
    [
    'title' => 'Nilai Sumatif',
    'route' => 'guru.sumatif.index',
    'icon' => 'fa-file-signature',
    'desc' => 'Input nilai akhir lingkup materi & semester.',
    'style' => 'accent-pink'
    ],
    [
    'title' => 'Rekap & Rapor',
    'route' => 'guru.rapor.index',
    'icon' => 'fa-print',
    'desc' => 'Cetak rapor dan lihat rekapitulasi nilai.',
    'style' => 'accent-teal'
    ],
    ];
    @endphp

    @foreach ($menus as $menu)
    <div class="col-md-6 col-lg-4">
        <!-- Kartu bisa diklik seluruhnya menggunakan stretched-link -->
        <div class="card menu-card shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column">

                <div class="d-flex justify-content-between align-items-start">
                    <!-- Icon Box -->
                    <div class="icon-wrapper {{ $menu['style'] }}">
                        <i class="fas {{ $menu['icon'] }}"></i>
                    </div>

                    <!-- Arrow Button (Hiasan) -->
                    <div class="btn-arrow {{ $menu['style'] }}">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>

                <h5 class="card-title">{{ $menu['title'] }}</h5>
                <p class="card-desc">{{ $menu['desc'] }}</p>

                <!-- Link Utama -->
                <a href="{{ route($menu['route']) }}" class="stretched-link text-decoration-none fw-bold mt-auto" style="font-size: 0.9rem; color: inherit;">
                    Buka Menu <i class="fas fa-chevron-right ms-1" style="font-size: 0.7em;"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection