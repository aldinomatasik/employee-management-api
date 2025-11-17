<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'nama_lengkap', 'email', 'nomor_telepon', 'tanggal_lahir', 'alamat', 'tanggal_masuk',
        'departemen_id', 'jabatan_id', 'status'
    ];

    public $timestamps = false;
}