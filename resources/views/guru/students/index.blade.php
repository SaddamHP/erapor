@extends('layouts.guru')

@section('content')
<style>
    /* 1. Card & Container */
    .student-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        background: #fff;
        overflow: hidden;
    }

    /* 2. Header Gradient Hijau */
    .header-info {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        /* Warna Emerald Green */
        padding: 30px;
        border-radius: 16px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
    }

    .header-bg-pattern {
        position: absolute;
        right: -20px;
        bottom: -40px;
        font-size: 10rem;
        opacity: 0.1;
        transform: rotate(-10deg);
        color: white;
    }

    /* 3. Avatar Inisial */
    .avatar-initial {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        margin-right: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* 4. Badge Gender */
    .badge-gender {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .gender-male {
        background-color: #e0f2fe;
        color: #0284c7;
    }

    /* Sky Blue */
    .gender-female {
        background-color: #fce7f3;
        color: #db2777;
    }

    /* Pink */

    /* 5. Table Styling */
    .table-modern {
        margin-bottom: 0;
    }

    .table-modern thead th {
        background-color: #f9fafb;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 16px 24px;
        border-bottom: 2px solid #e5e7eb;
    }

    .table-modern tbody td {
        padding: 16px 24px;
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
    }

    .table-modern tbody tr:hover {
        background-color: #f9fafb;
    }

    /* 6. Action Buttons */
    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
    }

    .btn-detail {
        background: #d1fae5;
        color: #059669;
    }

    .btn-edit {
        background: #ffedd5;
        color: #ea580c;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        filter: brightness(0.95);
    }
</style>

<!-- NAVIGASI ATAS (LINK KE DASHBOARD) -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('guru.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
    </a>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('guru.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active">Data Siswa</li>
        </ol>
    </nav>
</div>

<!-- HEADER SECTION -->
<div class="header-info">
    <i class="fas fa-users header-bg-pattern"></i>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center position-relative z-1 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Data Siswa</h2>
            <p class="mb-0 opacity-90">
                <span class="badge bg-white bg-opacity-25 border border-white border-opacity-50">
                    <i class="fas fa-chalkboard-teacher me-1"></i> Kelas {{ $schoolClass->kelas }}
                </span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light text-success fw-bold shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-excel me-2"></i> Import Excel
            </button>
            <a href="{{ route('guru.students.create') }}" class="btn btn-warning text-white fw-bold shadow-sm rounded-pill px-3">
                <i class="fas fa-user-plus me-2"></i> Tambah Siswa
            </a>
        </div>
    </div>
</div>

<!-- ALERT SUCCESS -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- MAIN CARD TABLE -->
<div class="card student-card">
    <div class="card-header bg-white py-3 px-4 border-bottom-0 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-secondary text-uppercase small ls-1">Daftar Anggota Kelas ({{ $students->count() }})</h6>
        <div class="d-none d-md-block">
            <div class="input-group input-group-sm" style="width: 250px;">
                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="searchSiswa" class="form-control bg-light border-0" placeholder="Cari nama siswa...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="40%">Identitas Siswa</th>
                        <th width="15%">Jenis Kelamin</th>
                        <th width="20%">NIS / NISN</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelSiswa">
                    @forelse($students as $student)
                    @php
                    // Logika Warna Random untuk Avatar
                    $bgColors = ['#f87171', '#fb923c', '#fbbf24', '#a3e635', '#34d399', '#22d3ee', '#818cf8', '#e879f9'];
                    $randomBg = $bgColors[$loop->index % count($bgColors)];

                    // Cek Gender
                    $isMale = ($student->jenis_kelamin == 'L' || $student->jenis_kelamin == 'Laki-laki');
                    @endphp
                    <tr class="nama-siswa">
                        <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-initial" style="background-color: {{ $randomBg }}">
                                    {{ strtoupper(substr($student->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">{{ $student->nama }}</h6>
                                    <small class="text-muted">Siswa Aktif</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-gender {{ $isMale ? 'gender-male' : 'gender-female' }}">
                                <i class="fas {{ $isMale ? 'fa-mars' : 'fa-venus' }}"></i>
                                {{ $isMale ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark">{{ $student->nisn }}</span>
                                <small class="text-muted">NIS: {{ $student->nis ?? '-' }}</small>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <!-- Tombol Detail (Panggil Modal) -->
                                <button class="btn-action btn-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $student->id_siswa }}"
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <!-- Tombol Edit -->
                                <a href="{{ route('guru.students.edit', $student->id_siswa) }}" class="btn-action btn-edit" title="Edit Data">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('guru.students.destroy', $student->id_siswa) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus siswa ini? Data nilai akan hilang permanen.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Hapus Siswa">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL DETAIL -->
                    <!-- PERBAIKAN SCROLL: Hapus class 'modal-dialog-scrollable' agar modal bisa discroll full page -->
                    <div class="modal fade" id="detailModal{{ $student->id_siswa }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 overflow-hidden bg-light">
                                @include('guru.students.show', ['student' => $student])
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted opacity-50">
                                <i class="fas fa-user-graduate fa-4x mb-3"></i>
                                <p class="mb-0 fw-bold">Belum ada data siswa.</p>
                                <small>Silakan tambahkan data atau import Excel.</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL IMPORT EXCEL -->
<div class="modal fade" id="importModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('guru.students.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-file-excel me-2"></i> Import Data Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-cloud-upload-alt fa-3x text-success"></i>
                    </div>
                    <p class="text-muted mb-3">Upload file Excel (.xlsx / .csv) sesuai format template.</p>

                    <input type="file" name="file" class="form-control mb-2" required>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Import Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    document.getElementById('searchSiswa').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();

        // Ambil semua baris siswa
        let rows = document.querySelectorAll('#tabelSiswa tr');

        rows.forEach(row => {
            // Ambil nama siswa dari kolom Identitas
            let nama = row.querySelector('h6')?.innerText.toLowerCase() || '';

            row.style.display = nama.includes(keyword) ? '' : 'none';
        });
    });
</script>



@endsection