<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $primaryKey = 'id_guru';

    protected $fillable = [
        'user_id',
        'nama_guru',
        'email',
        'nip',
        'id_kelas',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function schoolClass() {
        return $this->belongsTo(SchoolClass::class, 'id_kelas');
    }
}
