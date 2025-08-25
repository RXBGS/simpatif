<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleDetail extends Model
{
    protected $fillable = [
        'schedule_header_id',
        'kombinasi_detail_id',
        'ruangan_id',
        'timeslot_id',
        'hari',
    ];
    public $timestamps = false;

    public function header()
    {
        return $this->belongsTo(ScheduleHeader::class, 'schedule_header_id');
    }

    public function kombinasiDetail()
    {
        return $this->belongsTo(KombinasiDetail::class, 'kombinasi_detail_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(RuanganModel::class, 'ruangan_id', 'id_ruangan');
    }

    public function timeslot()
    {
        return $this->belongsTo(Timeslot::class);
    }
}
