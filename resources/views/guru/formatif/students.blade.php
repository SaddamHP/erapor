@extends('layouts.guru')

@section('content')
<style>
    /* 1. Container Styling */
    .card-list {
        border: none;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    /* 2. Header Gradient */
    .header-gradient {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        padding: 25px 30px;
        color: white;
        border-radius: 16px 16px 0 0;
        position: relative;
        overflow: hidden;
    }

    .header-bg-icon {
        position: absolute;
        right: 20px;
        bottom: -20px;
        font-size: 8rem;
        opacity: 0.1;
        transform: rotate(-15deg);
        color: white;
    }

    /* 3. Table Styling */
    .table-custom thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 15px 25px;
        border-bottom: 2px solid #e9ecef;
    }

    .table-custom tbody td {
        padding: 15px 25px;
        vertical-align: middle;
        border-bottom: 1px solid #f8f9fa;
    }

    .table-custom tr:hover {
        background-color: #fcfcfc;
    }

    /* 4. Student Avatar */
    .avatar-initial {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #495057;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        margin-right: 15px;
    }

    /* 5. Input Modal Styling */
    .tp-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.2s;
    }

    .tp-box:focus-within {
        background: #fff;
        border-color: #86b7fe;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    }

    .tp-label {
        font-size: 0.9rem;
        color: #333;
        margin-bottom: 8px;
        font-weight: 600;
        display: block;
    }

    /* 6. Score Badge */
    .badge-score {
        background: #e3f2fd;
        color: #0d47a1;
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
    }
</style>

<!-- Breadcrumb & Navigation -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('guru.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('guru.formatif.index') }}" class="text-decoration-none">Formatif</a></li>
            <li class="breadcrumb-item active">{{ $subject->mata_pelajaran }}</li>
        </ol>
    </nav>
    <a href="{{ route('guru.formatif.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card card-list">
    <!-- Header Card yang Lebih Menarik -->
    <div class="header-gradient">
        <i class="fas fa-file-signature header-bg-icon"></i>
        <h4 class="fw-bold mb-1">Input Nilai Formatif</h4>
        <div class="d-flex align-items-center opacity-75">
            <span class="me-3"><i class="fas fa-book me-1"></i> {{ $subject->mata_pelajaran }}</span>
            <span class="me-3">|</span>
            <span><i class="fas fa-clock me-1"></i> Semester {{ $semester->semester ?? '-' }}</span>
        </div>
    </div>

    <!-- Toolbar (Search & Filter - Opsional visual saja) -->
    <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
        <span class="text-muted small fw-bold text-uppercase ls-1 ms-2">Daftar Siswa ({{ count($students) }})</span>
        <div class="d-none d-md-block">
            <div class="input-group input-group-sm" style="width: 250px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="searchSiswa" class="form-control border-start-0 ps-0" placeholder="Cari siswa...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="40%">Nama Siswa</th>
                    <th width="20%" class="text-center">Status Nilai</th>
                    <th width="20%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelSiswa">
                @forelse($students as $student)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <!-- Avatar Inisial -->
                            <div class="avatar-initial">
                                {{ strtoupper(substr($student->nama, 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-0 text-dark fw-bold">{{ $student->nama }}</h6>
                                <small class="text-muted">NIS: {{ $student->nis ?? '-' }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        {{-- Logika Dummy untuk Status (Nanti bisa diganti logika real: if($student->nilai_count > 0)...) --}}
                        <span class="badge bg-light text-secondary border rounded-pill px-3">
                            <i class="fas fa-circle text-warning me-1" style="font-size: 0.5rem;"></i> Belum Lengkap
                        </span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#nilaiModal{{ $student->id_siswa }}">
                            <i class="fas fa-pen me-1"></i> Input Nilai
                        </button>
                    </td>
                </tr>

                <!-- MODAL INPUT NILAI (Looping inside loop is okay for simple logic) -->
                <div class="modal fade" id="nilaiModal{{ $student->id_siswa }}" tabindex="-1" data-bs-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <form method="POST" action="{{ route('guru.formatif.store') }}">
                            @csrf

                            <!-- Hidden Inputs -->
                            <input type="hidden" name="id_siswa" value="{{ $student->id_siswa }}">
                            <input type="hidden" name="id_subject" value="{{ $subject->id_subject }}">
                            <input type="hidden" name="semester_id" value="{{ $semester->id }}">

                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header bg-primary text-white">
                                    <div>
                                        <h5 class="modal-title fw-bold">Input Nilai Formatif</h5>
                                        <small class="opacity-75">Siswa: {{ $student->nama }}</small>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body bg-light">
                                    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4">
                                        <i class="fas fa-info-circle fa-lg me-3"></i>
                                        <div>
                                            <small class="d-block fw-bold">Petunjuk Pengisian:</small>
                                            <small>Masukkan nilai antara 0 - 100 untuk setiap Tujuan Pembelajaran (TP).</small>
                                        </div>
                                    </div>

                                    @forelse($learningObjectives as $tp)
                                    <div class="tp-box">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <label class="tp-label">
                                                <span class="badge bg-primary me-2">TP {{ $loop->iteration }}</span>
                                                {{ $tp->tujuan_pembelajaran }}
                                            </label>
                                        </div>

                                        <!-- Input Group yang Clean -->
                                        <div class="input-group">
                                            <input type="number"
                                                name="nilai[{{ $tp->id_tp }}]"
                                                class="form-control"
                                                placeholder="0"
                                                min="0"
                                                max="100"
                                                required
                                                {{-- Jika nanti ada fitur edit, tambahkan value="{{ $existing_score }}" --}}>
                                            <span class="input-group-text bg-white text-muted">/100</span>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center py-5">
                                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                        <p class="fw-bold text-muted">Belum ada Tujuan Pembelajaran (TP)</p>
                                        <p class="small text-muted">Silakan tambahkan TP terlebih dahulu pada menu Tujuan Pembelajaran.</p>
                                    </div>
                                    @endforelse
                                </div>

                                <div class="modal-footer bg-white">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    @if($learningObjectives->count() > 0)
                                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                                        <i class="fas fa-save me-1"></i> Simpan Nilai
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- END MODAL -->

                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-users-slash fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">Tidak ada siswa ditemukan di kelas ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('searchSiswa').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tabelSiswa tr');

        rows.forEach(row => {
            // Ambil nama siswa (ada di <h6>)
            let nama = row.querySelector('h6')?.innerText.toLowerCase() || '';

            row.style.display = nama.includes(keyword) ? '' : 'none';
        });
    });
</script>

@endsection