@extends('layouts.admin')

@section('content')
<style>
    .table-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .card-header-custom {
        background: white;
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .search-box {
        position: relative;
        min-width: 250px;
    }

    .search-box input {
        border-radius: 25px;
        padding-left: 40px;
        border: 1px solid #e0e0e0;
        background: #f9f9f9;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }

    .custom-table thead th {
        background-color: #f8f9fa;
        font-size: 0.85rem;
        padding: 15px 20px;
        border-bottom: 2px solid #eaecf4;
    }

    .custom-table tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f2f2;
    }

    .badge-soft-primary {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    .badge-soft-info {
        background-color: rgba(13, 202, 240, 0.1);
        color: #0dcaf0;
    }

    .btn-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
    }

    .btn-edit {
        background: #fff4e5;
        color: #ff9800;
    }

    .btn-edit:hover {
        background: #ff9800;
        color: white;
    }

    .btn-delete {
        background: #ffebee;
        color: #f44336;
    }

    .btn-delete:hover {
        background: #f44336;
        color: white;
    }

    .avatar-char {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
    }
</style>

<div class="container-fluid px-0">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Manajemen Kelas</h4>
            <p class="text-muted small mb-0">Kelola daftar kelas dan jurusan.</p>
        </div>
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item">
                <a href="{{ url('/admin/dashboard') }}" class="text-decoration-none">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Data Kelas</li>
        </ol>
    </div>

    <div class="card table-card">

        <!-- Header -->
        <div class="card-header-custom">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="form-control" id="searchInput" placeholder="Cari kelas atau jurusan...">
            </div>

            <a href="{{ route('admin.classes.create') }}"
                class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-plus me-2"></i> Tambah Kelas
            </a>
        </div>

        <!-- Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table custom-table mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Kelas</th>
                            <th>Jurusan</th>
                            <th class="text-center">Tingkat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($schoolClass as $class)
                        <tr class="class-item">
                            <td class="text-center fw-bold text-muted">
                                {{ $loop->iteration + ($schoolClass->firstItem() - 1) }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-char">
                                        {{ strtoupper(substr($class->nama_kelas ?? $class->kelas ?? '--', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">
                                            {{ $class->nama_kelas ?? $class->kelas ?? '-' }}
                                        </div>

                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge badge-soft-info px-3 py-2 rounded-pill">
                                    {{ $class->jurusan }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge badge-soft-primary rounded-pill">
                                    Tingkat {{ $class->tingkat }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.classes.edit', $class) }}"
                                        class="btn-icon btn-edit"
                                        title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('admin.classes.destroy', $class) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn-icon btn-delete"
                                            title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                <p class="mb-0 text-muted">Belum ada data kelas.</p>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center small">
                <div class="text-muted">
                    Menampilkan {{ $schoolClass->count() }} dari {{ $schoolClass->total() }} data
                </div>
                {{ $schoolClass->links('pagination::bootstrap-5') }}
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