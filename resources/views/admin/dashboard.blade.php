@extends('layouts.admin')

@section('content')
<style>
    /* Custom CSS untuk mempercantik Dashboard */
    .welcome-banner {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: white;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '\f549';
        /* Ikon sekolah background */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        right: 20px;
        bottom: -20px;
        font-size: 10rem;
        opacity: 0.1;
        transform: rotate(-15deg);
    }

    .admin-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
        height: 100%;
        background: #fff;
    }

    .admin-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .card-icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 5rem;
        opacity: 0.1;
        transform: rotate(-15deg);
        transition: all 0.3s ease;
    }

    .admin-card:hover .card-icon-bg {
        transform: rotate(0deg) scale(1.1);
        opacity: 0.15;
    }

    .icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }

    .btn-action {
        border-radius: 20px;
        padding: 5px 20px;
        font-size: 0.9rem;
    }
</style>

<!-- Banner Sapaan -->
<div class="welcome-banner shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Selamat Datang, Admin!</h2>
            <p class="mb-0 opacity-75">Kelola data akademik E-Rapor sekolah dengan mudah dan efisien.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge bg-white text-primary p-2">
                <i class="far fa-clock me-1"></i> {{ date('l, d F Y') }}
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    @php
    $menus = [
    [
    'title' => 'Profil Sekolah',
    'route' => 'admin.schools.index',
    'icon' => 'fa-school',
    'color' => 'primary',
    'desc' => 'Identitas & data sekolah'
    ],
    [
    'title' => 'Data Kelas',
    'route' => 'admin.classes.index',
    'icon' => 'fa-door-open',
    'color' => 'success',
    'desc' => 'Manajemen rombongan belajar'
    ],
    [
    'title' => 'Data Mapel',
    'route' => 'admin.subjects.index',
    'icon' => 'fa-book',
    'color' => 'danger',
    'desc' => 'Daftar mata pelajaran'
    ],
    [
    'title' => 'Data Semester',
    'route' => 'admin.semesters.index',
    'icon' => 'fa-calendar-alt',
    'color' => 'warning',
    'desc' => 'Pengaturan tahun ajaran'
    ],
    [
    'title' => 'Data Guru',
    'route' => 'admin.teachers.index',
    'icon' => 'fa-chalkboard-teacher',
    'color' => 'info',
    'desc' => 'Manajemen tenaga pengajar'
    ],
    ];
    @endphp

    @foreach ($menus as $menu)
    <div class="col-xl-4 col-md-6">
        <div class="card admin-card shadow-sm h-100">
            <div class="card-body p-4 position-relative">
                <!-- Icon Background Besar -->
                <i class="fas {{ $menu['icon'] }} card-icon-bg text-{{ $menu['color'] }}"></i>

                <div class="d-flex align-items-start flex-column h-100">
                    <!-- Icon Kecil Warna-warni -->
                    <div class="icon-wrapper bg-{{ $menu['color'] }} bg-opacity-10 text-{{ $menu['color'] }}">
                        <i class="fas {{ $menu['icon'] }}"></i>
                    </div>

                    <h5 class="fw-bold text-dark mb-1">{{ $menu['title'] }}</h5>
                    <p class="text-muted small mb-4">{{ $menu['desc'] }}</p>

                    <div class="mt-auto">
                        <a href="{{ route($menu['route']) }}" class="btn btn-outline-{{ $menu['color'] }} btn-action stretched-link">
                            Kelola Data <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Garis Indikator di Kiri -->
            <div class="position-absolute start-0 top-0 bottom-0 bg-{{ $menu['color'] }}" style="width: 4px;"></div>
        </div>
    </div>
    @endforeach
</div>
@endsection