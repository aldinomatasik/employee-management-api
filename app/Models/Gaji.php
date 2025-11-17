<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    protected $table = 'gaji';

    protected $fillable = [
       'karyawan_id',
       'bulan',
       'gaji_pokok',
       'tunjangan',
       'potongan',
       'total_gaji'
    ];

    public function karyawan(){
        return $this->belongsTo(Karyawan::class);
    }
    public $timestamps = false;
}