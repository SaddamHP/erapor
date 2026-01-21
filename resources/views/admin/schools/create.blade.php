@extends('layouts.admin')

@section('title', 'Tambah Data Sekolah')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Tambah Data Sekolah</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.schools.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Sekolah</label>
                        <input type="text" name="nama_sekolah"
                               class="form-control @error('nama_sekolah') is-invalid @enderror"
                               value="{{ old('nama_sekolah') }}" required>
                        @error('nama_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">NPSN</label>
                        <input type="text" name="npsn" class="form-control" value="{{ old('npsn') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">NSS</label>
                        <input type="text" name="nss" class="form-control" value="{{ old('nss') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control @error('alamat') is-invalid @enderror"
                              rows="2" required>{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kelurahan</label>
                        <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kota"
                               class="form-control @error('kota') is-invalid @enderror"
                               value="{{ old('kota') }}" required>
                        @error('kota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" value="{{ old('website') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Kepala Sekolah</label>
                        <input type="text" name="kepala_sekolah"
                               class="form-control @error('kepala_sekolah') is-invalid @enderror"
                               value="{{ old('kepala_sekolah') }}" required>
                        @error('kepala_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIP Kepala Sekolah</label>
                        <input type="text" name="nip_kepala_sekolah"
                               class="form-control @error('nip_kepala_sekolah') is-invalid @enderror"
                               value="{{ old('nip_kepala_sekolah') }}" required>
                        @error('nip_kepala_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary me-2">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
