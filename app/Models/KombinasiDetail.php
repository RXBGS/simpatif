<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KombinasiDetail extends Model
{
    protected $table = 'kombinasi_detail';

    protected $fillable = [
        'kombinasi_jadwal_id',
        'id_matakuliah',
        'kelas',
        'id_dosen'
    ];

    public function kombinasi()
    {
        return $this->belongsTo(KombinasiJadwal::class, 'kombinasi_jadwal_id');
    }

    // Relasi ke Matakuliah
    public function matakuliah()
    {
        return $this->belongsTo(MatakuliahModel::class, 'id_matakuliah', 'id_matakuliah');
    }

    // Relasi ke Dosen
    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'id_dosen', 'id_dosen');
    }

    public function jadwalHeader()
    {
        return $this->belongsTo(
            KombinasiJadwal::class,   // model induk
            'kombinasi_jadwal_id',    // FK di tabel detail
            'id'                      // PK di tabel header
        );
    }

}
