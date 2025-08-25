<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatakuliahModel extends Model
{
    use HasFactory;

    protected $table = 'matakuliah';
    protected $primaryKey = 'id_matakuliah';

    protected $fillable = [
        'nama_matakuliah',
        'kode_matakuliah',
        'sks',
        'semester_tempuh',
        'praktikum',
    ];

    // Relasi many-to-many ke Dosen
    public function dosen()
    {
        return $this->belongsToMany(DosenModel::class, 'matakuliah_dosen', 'id_matakuliah', 'id_dosen');
    }
}
