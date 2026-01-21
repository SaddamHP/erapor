@extends('layouts.admin')

@section('title', 'Edit Data Sekolah')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Edit Data Sekolah</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.schools.update', $school) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Sekolah</label>
                        <input type="text" name="nama_sekolah"
                               class="form-control"
                               value="{{ old('nama_sekolah', $school->nama_sekolah) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">NPSN</label>
                        <input type="text" name="npsn"
                               class="form-control"
                               value="{{ old('npsn', $school->npsn) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">NSS</label>
                        <input type="text" name="nss"
                               class="form-control"
                               value="{{ old('nss', $school->nss) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $school->alamat) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos"
                               class="form-control"
                               value="{{ old('kode_pos', $school->kode_pos) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kelurahan</label>
                        <input type="text" name="kelurahan"
                               class="form-control"
                               value="{{ old('kelurahan', $school->kelurahan) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan"
                               class="form-control"
                               value="{{ old('kecamatan', $school->kecamatan) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kota"
                               class="form-control"
                               value="{{ old('kota', $school->kota) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Website</label>
                        <input type="text" name="website"
                               class="form-control"
                               value="{{ old('website', $school->website) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email', $school->email) }}">
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Kepala Sekolah</label>
                        <input type="text" name="kepala_sekolah"
                               class="form-control"
                               value="{{ old('kepala_sekolah', $school->kepala_sekolah) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIP Kepala Sekolah</label>
                        <input type="text" name="nip_kepala_sekolah"
                               class="form-control"
                               value="{{ old('nip_kepala_sekolah', $school->nip_kepala_sekolah) }}" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
