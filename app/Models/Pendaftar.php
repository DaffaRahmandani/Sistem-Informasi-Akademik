<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    public $timestamps = false; 
    protected $table = 'pendaftar';

    protected $fillable = [
        'nim', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'no_telp', 'alamat', 'password', 'hobi',
        'fakultas_pilihan', 'prodi_pilihan', 'path_pas_foto',
        'path_ijazah', 'path_ktp', 
        'waktu_pendaftaran'
    ];
    protected $casts = [
        'waktu_pendaftaran' => 'datetime',
        'tanggal_lahir' => 'date',
    ];
}