@extends('layouts.admin')

@section('title', 'Profil Sekolah')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 80%);
        height: 150px;
        border-radius: 15px 15px 0 0;
        position: relative;
    }

    .school-avatar-container {
        position: absolute;
        bottom: -40px;
        left: 40px;
        background: #fff;
        padding: 5px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .school-avatar {
        width: 100px;
        height: 100px;
        background: #f8f9fa;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #4e4376;
    }

    .info-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 500;
        color: #2c3e50;
        font-size: 1.1rem;
    }

    .section-title {
        border-left: 4px solid #4e4376;
        padding-left: 15px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
    }

    .empty-state-card {
        border: 2px dashed #dee2e6;
        background: #f8f9fa;
    }
</style>

<div class="container-fluid px-0">

    <!-- HEADER SECTION (Breadcrumb & Title) -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Profil Sekolah</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Sekolah</li>
                </ol>
            </nav>
        </div>
    </div>

    @if (!$school)
    <!-- EMPTY STATE (Jika data belum ada) -->
    <div class="card empty-state-card text-center py-5 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-4 text-muted opacity-50">
                <i class="fas fa-school fa-4x"></i>
            </div>
            <h5 class="fw-bold text-dark">Data Sekolah Belum Diatur</h5>
            <p class="text-muted mb-4">Silakan lengkapi identitas sekolah untuk memulai sistem e-rapor.</p>
            <a href="{{ route('admin.schools.create') }}" class="btn btn-primary btn-lg rounded-pill px-4 shadow">
                <i class="fas fa-plus me-2"></i> Tambah Data Sekolah
            </a>
        </div>
    </div>

    @else
    <!-- MAIN PROFILE CARD (Jika data ada) -->
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

        <!-- Banner Header -->
        <div class="profile-header">
            <div class="school-avatar-container">
                <div class="school-avatar">
                    <!-- Gunakan Logo Sekolah jika ada, jika tidak gunakan Icon -->
                    <i class="fas fa-university"></i>
                </div>
            </div>
        </div>

        <div class="card-body pt-5 px-4 px-md-5 mt-3">

            <!-- Judul Sekolah & Kota -->
            <div class="row align-items-end mb-5">
                <div class="col-md-8">
                    <h2 class="fw-bold text-dark mb-1">{{ $school->nama_sekolah }}</h2>
                    <p class="text-muted mb-0">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i> {{ $school->kota }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1"
                            data-bs-toggle="modal" data-bs-target="#detailModal">
                            <i class="fas fa-eye me-1"></i> Detail Lengkap
                        </button>

                        <a href="{{ route('admin.schools.edit', $school) }}"
                            class="btn btn-warning btn-sm text-white rounded-pill px-3 py-1 shadow-sm">
                            <i class="fas fa-edit me-1"></i> Edit Data
                        </a>
                    </div>
                </div>

            </div>

            <hr class="bg-light my-4">

            <!-- Grid Informasi -->
            <div class="row g-5">
                <!-- Kolom Kiri: Identitas -->
                <div class="col-md-6">
                    <h5 class="section-title">Identitas Lembaga</h5>

                    <div class="mb-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3 mt-1 text-primary"><i class="fas fa-building fa-lg"></i></div>
                            <div>
                                <div class="info-label">Nama Sekolah</div>
                                <div class="info-value">{{ $school->nama_sekolah }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3 mt-1 text-primary"><i class="fas fa-map text-success fa-lg"></i></div>
                            <div>
                                <div class="info-label">Kota / Kabupaten</div>
                                <div class="info-value">{{ $school->kota }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Pimpinan -->
                <div class="col-md-6">
                    <h5 class="section-title">Pimpinan Sekolah</h5>

                    <div class="card bg-light border-0 rounded-3">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="bg-white rounded-circle p-3 shadow-sm me-3 text-primary">
                                <i class="fas fa-user-tie fa-lg"></i>
                            </div>
                            <div>
                                <div class="info-label mb-0">Kepala Sekolah</div>
                                <div class="info-value fw-bold text-primary">{{ $school->kepala_sekolah }}</div>
                                <small class="text-muted">Penanggung Jawab Utama</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer area if needed -->
            <div class="mt-5 text-end">
                <small class="text-muted fst-italic">Data terakhir diperbarui: {{ now()->format('d M Y') }}</small>
            </div>
        </div>
    </div>
    @endif

    <!-- MODAL DETAIL -->
    @if ($school)
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-info-circle me-2"></i> Detail Sekolah
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @include('admin.schools.show', ['school' => $school])
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection