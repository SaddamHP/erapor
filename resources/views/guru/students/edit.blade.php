@extends('layouts.guru')

@section('content')
<h4 class="mb-3">Edit Data Siswa</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ route('guru.students.update', $student->id_siswa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label>NIS</label>
                    <input type="text" name="nis" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>NISN</label>
                    <input type="text" name="nisn" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="">- Pilih -</option>
                        <option>L</option>
                        <option>P</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Agama</label>
                    <input type="text" name="agama" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control"></textarea>
                </div>

                <div class="col-md-6">
                    <label>Status Keluarga</label>
                    <input type="text" name="status_keluarga" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Anak Ke</label>
                    <input type="text" name="anak_ke" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Pendidikan Sebelumnya</label>
                    <input type="text" name="pendidikan_sebelumnya" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Diterima di Kelas</label>
                    <input type="text" name="diterima_di_kelas" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Tanggal diterima</label>
                    <input type="date" name="tanggal_diterima" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Nama Ayah</label>
                    <input type="text" name="nama_ayah" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Nama Ibu</label>
                    <input type="text" name="nama_ibu" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>pekerjaan_ayah</label>
                    <input type="text" name="pekerjaan_ayah" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Pekerjaan Ibu</label>
                    <input type="text" name="pekerjaan_ibu" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Telepon Orangtua</label>
                    <input type="text" name="telp_orangtua" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>nama_wali</label>
                    <input type="text" name="nama_wali" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Pekerjaan Wali</label>
                    <input type="text" name="pekerjaan_wali" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Alamat Wali</label>
                    <textarea name="alamat_wali" class="form-control"></textarea>
                </div>

                <div class="col-md-6">
                    <label>Telepon Wali</label>
                    <input type="text" name="telp_wali" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Sakit</label>
                    <input type="text" name="sakit" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Izin</label>
                    <input type="text" name="izin" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Alfa</label>
                    <input type="text" name="alfa" class="form-control">
                </div>
            </div>

            <hr>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('guru.students.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
