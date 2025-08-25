<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KombinasiJadwal extends Model
{
    protected $table = 'kombinasi_jadwal';

    protected $fillable = [
        'nama_jadwal',
        'tahun_akademik',
        'semester'
    ];

    public function details()
    {
        return $this->hasMany(KombinasiDetail::class, 'kombinasi_jadwal_id');
    }

    public function matakuliah()
    {
        return $this->belongsTo(MatakuliahModel::class, 'id_matakuliah');
    }

    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'id_dosen');
    }
}
