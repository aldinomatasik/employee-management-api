<?php
namespace App\Models;

use Illuminate\Database\DBAL\TimestampType;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
       'karyawan_id',
       'tanggal',
       'waktu_masuk',
       'waktu_keluar',
       'status_absensi'
    ];

    public function karyawan(){
        return $this->belongsTo(Karyawan::class);
    }

    public $timestamps = false;
}