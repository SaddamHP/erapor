@extends('layouts.guru')

@section('content')
<style>
    /* Styling Card Utama */
    .card-modern {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background: white;
        overflow: hidden;
    }

    /* Styling Header Card */
    .card-header-custom {
        padding: 20px 25px;
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Styling Table */
    .table-custom thead th {
        background-color: #f8f9fc;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 20px;
        border-bottom: 2px solid #eaecf4;
    }

    .table-custom tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        color: #333;
        border-bottom: 1px solid #f8f9fa;
    }

    .table-custom tr:hover {
        background-color: #fcfcfc;
    }

    /* Subject Badge (Mata Pelajaran) */
    .subject-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        background-color: #e3f2fd;
        color: #1565c0;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        gap: 8px;
    }

    /* TP Content Text */
    .tp-text {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #444;
    }

    /* Action Buttons */
    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        border: none;
    }

    .btn-edit {
        background: #fff3e0;
        color: #f57c00;
    }

    .btn-edit:hover {
        background: #f57c00;
        color: white;
        transform: translateY(-2px);
    }

    .btn-delete {
        background: #ffebee;
        color: #d32f2f;
    }

    .btn-delete:hover {
        background: #d32f2f;
        color: white;
        transform: translateY(-2px);
    }

    /* Empty State */
    .empty-state {
        padding: 50px 20px;
        text-align: center;
    }

    .empty-icon {
        font-size: 4rem;
        color: #e0e0e0;
        margin-bottom: 15px;
    }
</style>

<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tujuan Pembelajaran</h4>
        <p class="text-muted small mb-0">Kelola target kompetensi yang harus dicapai siswa.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('guru.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">TP</li>
        </ol>
    </nav>
</div>

<!-- Main Card -->
<div class="card card-modern">

    <!-- Card Header: Search (Optional) & Add Button -->
    <div class="card-header-custom">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3">
                <i class="fas fa-bullseye fa-lg"></i>
            </div>
            <h6 class="mb-0 fw-bold">Daftar Tujuan Pembelajaran</h6>
        </div>

        <a href="{{ route('guru.learning-objectives.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm btn-sm fw-bold">
            <i class="fas fa-plus me-2"></i> Tambah Data
        </a>
    </div>

    <!-- Card Body: Table -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="25%">Mata Pelajaran</th>
                        <th width="55%">Deskripsi Tujuan Pembelajaran</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($learningObjectives as $tp)
                    <tr>
                        <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="subject-badge">
                                <i class="fas fa-book"></i>
                                <!-- Menggunakan optional chaining in case relation null -->
                                {{ $tp->subject->nama_mapel ?? $tp->subject->mata_pelajaran ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="tp-text">
                                {{ $tp->tujuan_pembelajaran }}
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('guru.learning-objectives.edit', $tp->id_tp) }}"
                                    class="btn-action btn-edit"
                                    title="Edit TP">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>

                                <form action="{{ route('guru.learning-objectives.destroy', $tp->id_tp) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus TP ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Hapus TP">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list empty-icon"></i>
                                <h6 class="fw-bold text-secondary">Belum ada Data</h6>
                                <p class="text-muted small mb-3">Tujuan pembelajaran belum ditambahkan untuk kelas ini.</p>
                                <a href="{{ route('guru.learning-objectives.create') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                                    <i class="fas fa-plus me-1"></i> Tambah Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer (Pagination) -->
    <div class="card-footer bg-white border-top-0 py-3">
        <div class="d-flex justify-content-between align-items-center small text-muted">
            <div>Menampilkan {{ $learningObjectives->count() }} data</div>

        </div>
    </div>
</div>
@endsection