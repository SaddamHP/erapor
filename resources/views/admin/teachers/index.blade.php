@extends('layouts.admin')

@section('title', 'Data Guru')

@section('content')
<style>
    /* Card Container */
    .teacher-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        background: white;
    }

    /* Header Tools */
    .card-tools {
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    /* Avatar Styling */
    .avatar-circle {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.1rem;
        margin-right: 15px;
        text-transform: uppercase;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    /* Variasi Warna Avatar */
    .bg-gradient-1 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .bg-gradient-2 {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%);
    }

    .bg-gradient-3 {
        background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        color: #2c3e50;
    }

    .bg-gradient-4 {
        background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
    }

    /* Table Styling */
    .table-directory thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 25px;
        border-bottom: 2px solid #eaecf4;
    }

    .table-directory tbody td {
        padding: 15px 25px;
        vertical-align: middle;
        border-bottom: 1px solid #f8f9fa;
    }

    .table-directory tr:hover {
        background-color: #fafbfc;
    }

    /* NIP Styling */
    .nip-badge {
        font-family: 'Courier New', monospace;
        background: #f1f3f5;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
    }

    /* Action Buttons */
    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
    }

    .btn-edit-soft {
        background: #e3f2fd;
        color: #1976d2;
    }

    .btn-edit-soft:hover {
        background: #1976d2;
        color: white;
    }

    .btn-delete-soft {
        background: #ffebee;
        color: #d32f2f;
    }

    .btn-delete-soft:hover {
        background: #d32f2f;
        color: white;
    }

    /* Search Box */
    .search-box {
        position: relative;
    }

    .search-box input {
        border-radius: 20px;
        padding-left: 35px;
        border: 1px solid #e0e0e0;
        background: #fcfcfc;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
    }
</style>

<div class="container-fluid px-0">

    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">Direktori Guru</h4>
            <p class="text-muted small mb-0">Kelola data pengajar dan wali kelas.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Guru</li>
            </ol>
        </nav>
    </div>

    <!-- Main Card -->
    <div class="card teacher-card">

        <!-- Tools Section -->
        <div class="card-tools">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Cari nama atau NIP..." style="width: 250px;">
            </div>
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fas fa-user-plus me-2"></i> Tambah Guru
            </a>
        </div>

        <!-- Table Content -->
        <div class="card-body p-0">
            @if($teachers->count())
            <div class="table-responsive">
                <table class="table table-directory mb-0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="40%">Profil Pengajar</th>
                            <th width="20%">NIP / Identitas</th>
                            <th width="20%">Tugas Wali Kelas</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <!-- Logic Warna Avatar Random -->
                        @php
                        $gradients = ['bg-gradient-1', 'bg-gradient-2', 'bg-gradient-3', 'bg-gradient-4'];
                        $randomGradient = $gradients[$loop->index % 4];
                        // Ambil huruf pertama nama
                        $initial = strtoupper(substr($teacher->nama_guru, 0, 1));
                        @endphp

                        <tr class="class-item">
                            <td class="text-center text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <!-- Avatar Huruf -->
                                    <div class="avatar-circle {{ $randomGradient }}">
                                        {{ $initial }}
                                    </div>

                                    <!-- Nama & Email -->
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">{{ $teacher->nama_guru }}</span>
                                        <div class="small text-muted">
                                            <i class="far fa-envelope me-1 text-primary opacity-50"></i>
                                            {{ Str::limit($teacher->email ?? 'Belum ada email', 30) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($teacher->nip)
                                <span class="nip-badge">
                                    <i class="far fa-id-card me-1"></i> {{ $teacher->nip }}
                                </span>
                                @else
                                <span class="text-muted small fst-italic">- Tidak ada NIP -</span>
                                @endif
                            </td>
                            <td>
                                <!-- Pengecekan Relasi Kelas -->
                                @if(isset($teacher->schoolClass) && $teacher->schoolClass)
                                <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3 py-2">
                                    <i class="fas fa-chalkboard-teacher me-1"></i>
                                    Kelas {{ $teacher->schoolClass->kelas }}
                                </span>
                                @else
                                <span class="text-muted small">
                                    <i class="fas fa-minus-circle me-1 opacity-50"></i> Bukan Wali Kelas
                                </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn-action btn-edit-soft" title="Edit Data">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-action btn-delete-soft" title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-chalkboard-teacher fa-4x text-muted opacity-25"></i>
                </div>
                <h5 class="fw-bold text-secondary">Data Guru Masih Kosong</h5>
                <p class="text-muted">Silakan tambahkan data guru pengajar baru.</p>
                <a href="{{ route('admin.teachers.create') }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2">
                    <i class="fas fa-plus me-1"></i> Tambah Data
                </a>
            </div>
            @endif
        </div>

        <!-- Footer / Pagination -->
        <div class="card-footer bg-white border-top-0 py-3">
            <div class="d-flex justify-content-between align-items-center small text-muted">
                <div>Total Guru: <strong>{{ $teachers->count() }}</strong> Orang</div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();
        let items = document.querySelectorAll('.class-item');

        items.forEach(function(item) {
            let text = item.innerText.toLowerCase();

            if (text.includes(keyword)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endsection