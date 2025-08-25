<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenModel extends Model
{
    use HasFactory;

    protected $table = 'dosen';
    protected $primaryKey = 'id_dosen';

    protected $fillable = [
        'nama_dosen',
        'nidn',
        'jabatan',
        'email',
        'foto',
    ];

    // Relasi many-to-many ke Matakuliah
    public function matakuliah()
    {
        return $this->belongsToMany(MatakuliahModel::class, 'matakuliah_dosen', 'id_dosen', 'id_matakuliah');
    }

    // Accessor untuk mendapatkan URL foto dosen
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        return asset('storage/foto_dosen/default.png');
    }
}
