<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /* --------------------------------------------------- */
    public function up(): void
    {
        /* ---------- HEADER ---------- */
        Schema::create('schedule_headers', function (Blueprint $t) {
            $t->id();
            $t->string('tahun_akademik');
            $t->enum('periode', ['genap', 'gasal']);
            $t->timestamp('generated_at');
        });

        /* ---------- DETAIL ---------- */
        Schema::create('schedule_details', function (Blueprint $t) {
            $t->id();

            /* relasi ke header jadwal */
            $t->foreignId('schedule_header_id')
              ->constrained('schedule_headers')
              ->cascadeOnDelete();

            /* relasi ke kombinasi_detail */
            $t->foreignId('kombinasi_detail_id')
              ->constrained('kombinasi_detail')
              ->cascadeOnDelete();

            /* relasi ke ruangan (PK string) */
            $t->string('ruangan_id');
            $t->foreign('ruangan_id')
              ->references('id_ruangan')
              ->on('ruangan')
              ->cascadeOnDelete();

            /* relasi ke timeslot */
            $t->foreignId('timeslot_id')
              ->constrained('timeslots')
              ->cascadeOnDelete();

            /* hari: Senin–Jumat */
            $t->string('hari');
        });
    }

    /* --------------------------------------------------- */
    public function down(): void
    {
        /* drop detail dulu baru header agar FK tidak bermasalah */
        Schema::dropIfExists('schedule_details');
        Schema::dropIfExists('schedule_headers');
    }
};
