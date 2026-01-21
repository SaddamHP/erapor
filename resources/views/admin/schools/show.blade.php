<div class="modal-header">
    <h5 class="modal-title">Detail Sekolah</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <table class="table table-bordered">
        <tr><th>Nama Sekolah</th><td>{{ $school->nama_sekolah }}</td></tr>
        <tr><th>NPSN</th><td>{{ $school->npsn }}</td></tr>
        <tr><th>NSS</th><td>{{ $school->nss }}</td></tr>
        <tr><th>Alamat</th><td>{{ $school->alamat }}</td></tr>
        <tr><th>Kode Pos</th><td>{{ $school->kode_pos }}</td></tr>
        <tr><th>Kelurahan</th><td>{{ $school->kelurahan }}</td></tr>
        <tr><th>Kecamatan</th><td>{{ $school->kecamatan }}</td></tr>
        <tr><th>Kota</th><td>{{ $school->kota }}</td></tr>
        <tr><th>Website</th><td>{{ $school->website }}</td></tr>
        <tr><th>Email</th><td>{{ $school->email }}</td></tr>
        <tr><th>Kepala Sekolah</th><td>{{ $school->kepala_sekolah }}</td></tr>
        <tr><th>NIP Kepala Sekolah</th><td>{{ $school->nip_kepala_sekolah }}</td></tr>
    </table>
</div>