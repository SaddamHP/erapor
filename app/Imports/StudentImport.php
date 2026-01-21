<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Auth;

class StudentImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    private $id_kelas;

   public function __construct($id_kelas)
    {
        $this->id_kelas = $id_kelas;
    }

    public function model(array $row)
    {
        return new Student([
            'nis' => $row[1],
            'nisn' => $row[2],
            'nama' => $row[3],
            'jenis_kelamin' => $row[4],
            'tempat_lahir' => $row[5],
            'tanggal_lahir' => $row[6],
            'status_keluarga' => $row[7],
            'anak_ke' => $row[8],
            'pendidikan_sebelumnya' => $row[9],
            'diterima_di_kelas' => $row[10],
            'tanggal_diterima' => $row[11],
            'alamat' => $row[12],
            'nama_ayah' => $row[13],
            'nama_ibu' => $row[14],
            'pekerjaan_ayah' => $row[15],
            'pekerjaan_ibu' => $row[16],
            'telp_orangtua' => $row[17],
            'alamat_orangtua' => $row[18],
            'nama_wali' => $row[19],
            'pekerjaan_wali' => $row[20],
            'alamat_wali' => $row[21],
            'telp_wali' => $row[22],
            'sakit' => $row[23],
            'izin' => $row[24],
            'alfa' => $row[25],
            'id_kelas' => Auth::user()->teacher->schoolClass->id_kelas,
            'is_active' => true
        ]);
    }
}
