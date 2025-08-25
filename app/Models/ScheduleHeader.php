<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleHeader extends Model
{
    protected $casts = [
        'generated_at' => 'datetime',
    ];
    protected $fillable = ['tahun_akademik', 'semester', 'generated_at'];
    public $timestamps = false;

    public function details()
    {
        return $this->hasMany(ScheduleDetail::class);
    }
}
