<!-- CSS STYLE -->
<style>
    .bio-container {
        background: #fff;
        border-radius: 8px;
        padding: 0;
        border: 1px solid #dee2e6;
    }

    .bio-header {
        padding: 20px;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .bio-title {
        font-family: 'Segoe UI', sans-serif;
        font-weight: 700;
        color: #333;
        margin: 0;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-bio {
        width: 100%;
        border-collapse: collapse;
    }

    .table-bio tr {
        border-bottom: 1px solid #f0f0f0;
    }

    .table-bio tr:last-child {
        border-bottom: none;
    }

    .table-bio td {
        padding: 18px 25px;
        vertical-align: top;
    }

    /* Kolom Label */
    .bio-label {
        width: 30%;
        color: #555;
        font-weight: 600;
        background-color: #fcfcfc;
        border-right: 1px solid #f0f0f0;
    }

    /* Kolom Isi */
    .bio-value {
        color: #000;
        font-weight: 500;
        font-size: 1rem;
    }

    /* Dekorasi Garis Samping */
    .accent-border {
        border-left: 5px solid #0d6efd;
        /* Garis Biru Tebal di kiri */
    }
</style>

<!-- HTML CONTENT -->
<div class="bio-container accent-border shadow-sm">

    <div class="bio-header">
        <i class="fas fa-user-graduate text-primary fa-lg"></i>
        <h5 class="bio-title">Buku Induk Peserta Didik</h5>
    </div>

    <table class="table-bio">
        <tbody>
            <tr>
                <td class="bio-label">Nama Lengkap</td>
                <td class="bio-value fs-5 fw-bold text-dark">{{ $student->nama }}</td>
            </tr>
            <tr>
                <td class="bio-label">Jenis Kelamin</td>
                <td class="bio-value">{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="bio-label">Tempat, Tanggal Lahir</td>
                <td class="bio-value">
                    {{ $student->tempat_lahir }},
                    {{ \Carbon\Carbon::parse($student->tanggal_lahir)->translatedFormat('d F Y') }}
                </td>
            </tr>
            <tr>
                <td class="bio-label">Agama</td>
                <td class="bio-value">{{ $student->agama }}</td>
            </tr>
            <tr>
                <td class="bio-label">Alamat Domisili</td>
                <td class="bio-value">{{ $student->alamat }}</td>
            </tr>
            <tr>
                <td class="bio-label">Nama Orang Tua</td>
                <td class="bio-value">
                    <div class="d-flex flex-column">
                        <span><i class="fas fa-male me-2 text-secondary"></i> {{ $student->nama_ayah }}</span>
                        <span class="mt-1"><i class="fas fa-female me-2 text-secondary"></i> {{ $student->nama_ibu }}</span>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>