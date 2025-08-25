<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timeslot extends Model
{
    protected $fillable = ['kode', 'jam_ke', 'mulai', 'selesai', 'is_break'];

    // kolom is_break otomatis di-cast ke boolean
    protected $casts = [
        'is_break' => 'boolean',
    ];

    public $timestamps = false;   // tabel tidak memiliki created_at / updated_at

    /* Scope untuk mengambil slot aktif (bukan jam istirahat) */
    public function scopeActive($query)
    {
        return $query->where('is_break', false);
    }
}
