<style>
    /* Header Gradient Biru */
    .profile-header-modal {
        background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
        padding: 40px 20px 30px 20px;
        text-align: center;
        color: white;
        border-radius: 0 0 50% 50% / 20px;
        margin-bottom: 30px;
        position: relative;
    }

    /* Avatar Besar */
    .modal-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: white;
        color: #0d6efd;
        font-size: 3rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
        border: 4px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    /* Group Data */
    .detail-group {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        margin-bottom: 20px;
        border: 1px solid #f1f3f5;
        height: 100%;
    }

    /* Judul Bagian */
    .section-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0d6efd;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f3f5;
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Label & Value */
    .detail-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #8898aa;
        font-weight: 600;
        margin-bottom: 3px;
        display: block;
    }

    .detail-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: #32325d;
        line-height: 1.4;
        word-wrap: break-word;
    }
</style>

<!-- Tombol Close -->
<button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>

<!-- Header Profil -->
<div class="profile-header-modal">
    <div class="modal-avatar">
        {{ strtoupper(substr($student->nama, 0, 1)) }}
    </div>
    <h4 class="fw-bold mb-1">{{ $student->nama }}</h4>
    <p class="mb-0 opacity-75 fw-light">
        <i class="fas fa-id-card me-1"></i> NISN: {{ $student->nisn }}
    </p>
</div>

<!-- Konten Detail -->
<div class="container px-4 pb-4">
    <div class="row g-4">

        <!-- KOLOM KIRI -->
        <div class="col-lg-6">
            <div class="detail-group">
                <div class="section-title">
                    <i class="fas fa-user-circle"></i> Identitas Pribadi
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <span class="detail-label">NIS</span>
                        <span class="detail-value">{{ $student->nis ?? '-' }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Jenis Kelamin</span>
                        <span class="detail-value">
                            @if($student->jenis_kelamin == 'L' || $student->jenis_kelamin == 'Laki-laki')
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Laki-laki</span>
                            @else
                            <span class="badge bg-pink bg-opacity-10 text-danger rounded-pill px-3">Perempuan</span>
                            @endif
                        </span>
                    </div>
                    <div class="col-12">
                        <span class="detail-label">Tempat, Tanggal Lahir</span>
                        <span class="detail-value">
                            {{ $student->tempat_lahir }}, {{ \Carbon\Carbon::parse($student->tanggal_lahir)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Agama</span>
                        <span class="detail-value">{{ ucfirst($student->agama) }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Anak Ke-</span>
                        <span class="detail-value">{{ $student->anak_ke }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Status Keluarga</span>
                        <span class="detail-value">{{ $student->status_keluarga }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">No. Handphone</span>
                        <span class="detail-value">{{ $student->no_telp ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN -->
        <div class="col-lg-6">
            <!-- Akademik -->
            <div class="detail-group mb-4" style="height: auto;">
                <div class="section-title">
                    <i class="fas fa-school"></i> Data Akademik
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <span class="detail-label">Diterima di Kelas</span>
                        <span class="detail-value">{{ $student->diterima_di_kelas }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Tanggal Diterima</span>
                        <span class="detail-value">
                            {{ \Carbon\Carbon::parse($student->tanggal_diterima)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <div class="col-12">
                        <span class="detail-label">Pendidikan Sebelumnya</span>
                        <span class="detail-value">{{ $student->pendidikan_sebelumnya ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Orang Tua -->
            <div class="detail-group" style="height: auto;">
                <div class="section-title">
                    <i class="fas fa-user-friends"></i> Orang Tua & Alamat
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <span class="detail-label">Nama Ayah</span>
                        <span class="detail-value">{{ $student->nama_ayah ?? '-' }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Nama Ibu</span>
                        <span class="detail-value">{{ $student->nama_ibu ?? '-' }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Pekerjaan Ayah</span>
                        <span class="detail-value">{{ $student->pekerjaan_ayah ?? '-' }}</span>
                    </div>
                    <div class="col-6">
                        <span class="detail-label">Pekerjaan Ibu</span>
                        <span class="detail-value">{{ $student->pekerjaan_ibu ?? '-' }}</span>
                    </div>
                    <div class="col-12 border-top pt-2 mt-2">
                        <span class="detail-label"><i class="fas fa-map-marker-alt me-1"></i> Alamat Lengkap</span>
                        <span class="detail-value">{{ $student->alamat }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal-footer bg-light border-0 justify-content-between px-4 pb-4">
    <button type="button" class="btn btn-light text-muted" data-bs-dismiss="modal">Tutup</button>
    <a href="{{ route('guru.students.edit', $student->id_siswa) }}" class="btn btn-warning px-4 fw-bold text-white shadow-sm">
        <i class="fas fa-pencil-alt me-1"></i> Edit Data Lengkap
    </a>
</div>