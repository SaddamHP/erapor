<!-- CSS Styles -->
<style>
    .modern-cover {
        background: #fff;
        padding: 50px;
        min-height: 297mm;
        /* Tinggi A4 */
        position: relative;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: #333;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    /* Dekorasi Sudut (Opsional - Pemanis) */
    .corner-accent {
        position: absolute;
        width: 150px;
        height: 150px;
        border-top: 10px solid #2563eb;
        /* Biru Royal */
        border-left: 10px solid #2563eb;
        top: 30px;
        left: 30px;
        opacity: 0.8;
    }

    .corner-accent-bottom {
        position: absolute;
        width: 150px;
        height: 150px;
        border-bottom: 10px solid #1e293b;
        /* Biru Gelap */
        border-right: 10px solid #1e293b;
        bottom: 30px;
        right: 30px;
        opacity: 0.8;
    }



    .main-title {
        font-size: 3rem;
        /* Sangat besar */
        font-weight: 900;
        color: #1e293b;
        letter-spacing: 2px;
        margin: 0;
        line-height: 1;
    }

    .sub-title {
        font-size: 1.4rem;
        font-weight: 300;
        color: #64748b;
        margin-top: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    /* Garis Pemisah Cantik */
    .divider {
        width: 80px;
        height: 6px;
        background: linear-gradient(to right, #2563eb, #60a5fa);
        border-radius: 3px;
        margin: 40px auto;
    }

    .info-container {
        width: 100%;
        max-width: 650px;
        margin-top: 20px;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
    }

    .table-modern td {
        padding: 15px 10px;
        border-bottom: 1px solid #f1f5f9;
        /* Garis tipis antar baris */
        vertical-align: top;
        font-size: 1.1rem;
    }

    .table-modern tr:last-child td {
        border-bottom: none;
    }

    .label-modern {
        font-weight: 600;
        color: #475569;
        width: 30%;
    }

    .value-modern {
        color: #0f172a;
        font-weight: 500;
    }

    .year-container {
        margin-top: 60px;
        text-align: center;
    }

    .year-text {
        font-size: 1.2rem;
        color: #94a3b8;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .year-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: #2563eb;
        display: block;
        margin-top: -5px;
    }
</style>

<div class="modern-cover">

    <!-- Hiasan Sudut -->
    <div class="corner-accent"></div>
    <div class="corner-accent-bottom"></div>

    <!-- 2. Judul Besar -->
    <div class="text-center">
        <h1 class="main-title">RAPOR</h1>
        <h2 class="sub-title">Sekolah Menengah Kejuruan</h2>
    </div>

    <!-- Garis Pemisah -->
    <div class="divider"></div>

    <!-- 3. Informasi Sekolah -->
    <div class="info-container">
        <table class="table-modern">
            <tr>
                <td class="label-modern">Nama Sekolah</td>
                <td style="width: 20px;">:</td>
                <td class="value-modern text-uppercase fw-bold">{{ $school->nama_sekolah }}</td>
            </tr>
            <tr>
                <td class="label-modern">NPSN</td>
                <td>:</td>
                <td class="value-modern">{{ $school->npsn }}</td>
            </tr>
            <tr>
                <td class="label-modern">Alamat</td>
                <td>:</td>
                <td class="value-modern">
                    {{ $school->alamat }}<br>
                    <span style="font-size: 0.95rem; color: #64748b;">
                        {{ $school->desa }}, {{ $school->kecamatan }}<br>
                        {{ $school->kabupaten }} - {{ $school->provinsi }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label-modern">Kode Pos</td>
                <td>:</td>
                <td class="value-modern">{{ $school->kode_pos }}</td>
            </tr>
        </table>
    </div>

    <!-- 4. Tahun Pelajaran -->
    <div class="year-container">
        <span class="year-text">Tahun Pelajaran</span>
        <span class="year-number">{{ $semester->tahun_ajaran }}</span>
    </div>

</div>