@extends('layouts.admin')

@section('content')
<style>
    .modern-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        background: #ffffff;
        overflow: hidden;
    }

    .card-tools {
        padding: 20px 25px;
        background: #fff;
        border-bottom: 1px solid #f1f3f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .search-input-group {
        position: relative;
        width: 300px;
    }

    .search-input-group input {
        padding-left: 45px;
        border-radius: 30px;
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
    }

    .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
    }

    .table-modern thead th {
        background-color: #f8f9fc;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        padding: 16px 24px;
        border-bottom: 2px solid #edf2f9;
    }

    .table-modern tbody td {
        padding: 16px 24px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f9;
    }

    .subject-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: linear-gradient(135deg, #FF6B6B, #EE5253);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        margin-right: 15px;
    }

    .badge-level {
        background-color: #e3f2fd;
        color: #1976d2;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-action-group .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
    }

    .btn-edit-soft {
        background: #fff3cd;
        color: #ffc107;
    }

    .btn-delete-soft {
        background: #f8d7da;
        color: #dc3545;
    }
</style>

<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Mata Pelajaran</h4>
            <p class="text-muted small mb-0">Manajemen daftar mata pelajaran sekolah</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Mapel</li>
            </ol>
        </nav>
    </div>

    <div class="card modern-card">

        <!-- Toolbar -->
        <div class="card-tools">
            <div class="search-input-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="form-control" id="searchInput" placeholder="Cari mata pelajaran...">
            </div>
            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold">
                <i class="fas fa-plus me-2"></i> Tambah Mapel
            </a>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="60%">Nama Mata Pelajaran</th>
                        <th class="text-center" width="15%">Tingkat</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                    @php
                    $initial = strtoupper(substr($subject->mata_pelajaran, 0, 1));
                    @endphp
                    <tr class="class-item">
                        <td class="text-center fw-bold text-muted">
                            {{ $loop->iteration }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="subject-avatar">{{ $initial }}</div>
                                <div>
                                    <div class="fw-bold">{{ $subject->mata_pelajaran }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge-level">
                                Kelas {{ $subject->tingkat }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-action-group">
                                <a href="{{ route('admin.subjects.edit', $subject) }}"
                                    class="btn btn-edit-soft"
                                    title="Edit">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>

                                <form action="{{ route('admin.subjects.destroy', $subject) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete-soft" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-book-open fa-2x mb-3"></i>
                            <p class="mb-0">Belum ada mata pelajaran</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="card-footer bg-white py-3 border-top-0">
            <div class="d-flex justify-content-between small text-muted">
                <span>Menampilkan {{ count($subjects) }} data</span>
                <span>Total: {{ count($subjects) }} Mapel</span>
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