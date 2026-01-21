@extends('layouts.admin')

@section('title', 'Data Semester')

@section('content')
<style>
    /* Styling Card Utama */
    .semester-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    /* Header Styling */
    .card-header-modern {
        background: #fff;
        padding: 25px;
        border-bottom: 1px solid #edf2f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Table Styling */
    .table-modern thead th {
        background-color: #f8f9fa;
        color: #8898aa;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 20px;
        border-bottom: 2px solid #eaecf4;
    }

    .table-modern tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f2f2;
        color: #525f7f;
    }

    /* Highlight untuk Semester Aktif */
    .row-active {
        background-color: #f0fdf4 !important;
        /* Hijau sangat muda */
    }

    .row-active td {
        border-bottom: 1px solid #dcfce7 !important;
    }

    /* Badge Status */
    .status-badge {
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-active {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    .status-inactive {
        background-color: #f8f9fa;
        color: #6c757d;
        border: 1px solid #e9ecef;
    }

    /* Indikator Pulse (Kedip) untuk yang Aktif */
    .pulse-dot {
        width: 8px;
        height: 8px;
        background-color: #198754;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 rgba(25, 135, 84, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.4);
        }

        70% {
            box-shadow: 0 0 0 6px rgba(25, 135, 84, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(25, 135, 84, 0);
        }
    }

    /* Action Buttons */
    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
    }

    .btn-edit-soft {
        background: #fff8e1;
        color: #ffc107;
    }

    .btn-edit-soft:hover {
        background: #ffc107;
        color: white;
    }

    .btn-delete-soft {
        background: #fee2e2;
        color: #ef4444;
    }

    .btn-delete-soft:hover {
        background: #ef4444;
        color: white;
    }

    /* Tahun Ajaran Styling */
    .year-tag {
        font-family: 'Courier New', monospace;
        background: #e9ecef;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: bold;
        color: #343a40;
    }
</style>

<div class="container-fluid px-0">

    <!-- Title Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">Tahun Ajaran & Semester</h4>
            <p class="text-muted small mb-0">Atur periode akademik yang sedang berlangsung.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Semester</li>
            </ol>
        </nav>
    </div>

    <!-- Main Card -->
    <div class="card semester-card">
        <div class="card-header-modern">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-2 rounded me-3 text-primary">
                    <i class="fas fa-calendar-alt fa-lg"></i>
                </div>
                <h5 class="mb-0 fw-bold text-secondary">Daftar Semester</h5>
            </div>
            <a href="{{ route('admin.semesters.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus me-2"></i> Tambah Semester
            </a>
        </div>

        <div class="card-body p-0">
            @if($semesters->count())
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="25%">Tahun Ajaran</th>
                            <th width="25%">Semester</th>
                            <th width="25%">Status</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semesters as $s)
                        <!-- Tambahkan class khusus jika status aktif -->
                        <tr class="{{ $s->is_active ? 'row-active' : '' }}">
                            <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="year-tag">
                                    <i class="far fa-clock me-1 text-muted"></i> {{ $s->tahun_ajaran }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $s->semester }}</div>
                                <small class="text-muted">Periode Akademik</small>
                            </td>
                            <td>
                                @if($s->is_active)
                                <span class="status-badge status-active">
                                    <div class="pulse-dot"></div> Sedang Aktif
                                </span>
                                @else
                                <span class="status-badge status-inactive">
                                    <i class="fas fa-history text-muted"></i> Riwayat
                                </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.semesters.edit', $s) }}" class="btn-action btn-edit-soft" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>

                                    <form action="{{ route('admin.semesters.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus semester ini? Data rapor terkait mungkin akan hilang.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-action btn-delete-soft" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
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
                    <i class="fas fa-calendar-times fa-4x text-muted opacity-25"></i>
                </div>
                <h6 class="fw-bold text-secondary">Data Semester Kosong</h6>
                <p class="text-muted small">Belum ada tahun ajaran yang dibuat.</p>
            </div>
            @endif
        </div>

        <!-- Footer Info -->
        <div class="card-footer bg-light py-3 border-top-0 text-end">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i> Hanya satu semester yang boleh berstatus <strong>Aktif</strong> dalam satu waktu.
            </small>
        </div>
    </div>
</div>
@endsection