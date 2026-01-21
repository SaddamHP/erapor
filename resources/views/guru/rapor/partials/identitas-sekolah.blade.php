<!-- CSS SECTION -->
<style>
    .formal-container {
        margin-top: 3rem;
        padding: 20px 40px;
        background: #fff;
    }

    .formal-title {
        text-align: center;
        font-family: 'Times New Roman', serif;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 1.2rem;
        letter-spacing: 2px;
        margin-top: 3rem;
        margin-bottom: 40px;
        position: relative;
        display: inline-block;
        left: 50%;
        transform: translateX(-50%);
    }

    /* Garis bawah ganda pada judul */
    .formal-title::after {
        content: '';
        display: block;
        width: 120%;
        height: 3px;
        background: double #333;
        margin-left: -10%;
        margin-top: 5px;
    }

    .table-formal {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
    }

    .table-formal td {
        padding: 12px 5px;
        vertical-align: bottom;
        /* Agar teks sejajar garis bawah */
    }

    .formal-label {
        font-weight: bold;
        color: #444;
        width: 25%;
    }

    .formal-value {
        color: #000;
        border-bottom: 1px dashed #aaa;
        /* Garis titik-titik di bawah data */
        font-weight: 500;
        padding-left: 10px;
    }

    .formal-colon {
        width: 2%;
        text-align: center;
    }
</style>

<!-- CONTENT -->
<div class="formal-container">

    <div class="position-relative">
        <h5 class="formal-title">Identitas Sekolah</h5>
    </div>

    <table class="table-formal">
        <tr>
            <td class="formal-label">Nama Sekolah</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->nama_sekolah }}</td>
        </tr>
        <tr>
            <td class="formal-label">NPSN</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->npsn }}</td>
        </tr>
        <tr>
            <td class="formal-label">Alamat Lengkap</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->alamat }}</td>
        </tr>
        <tr>
            <td class="formal-label">Desa / Kelurahan</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->desa }}</td>
        </tr>
        <tr>
            <td class="formal-label">Kecamatan</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->kecamatan }}</td>
        </tr>
        <tr>
            <td class="formal-label">Kabupaten / Kota</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->kabupaten }}</td>
        </tr>
        <tr>
            <td class="formal-label">Provinsi</td>
            <td class="formal-colon">:</td>
            <td class="formal-value">{{ $school->provinsi }}</td>
        </tr>
    </table>
</div>

<div class="page-break"></div>