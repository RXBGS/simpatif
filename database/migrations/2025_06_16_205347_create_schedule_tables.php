<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedule_headers', function (Blueprint $t) {
            $t->id();
            $t->string('tahun_akademik');
            $t->enum('semester', ['genap','gasal']);
            $t->timestamp('generated_at');
        });

        Schema::create('schedule_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('schedule_header_id')
                ->constrained('schedule_headers')
                ->cascadeOnDelete();

            $t->unsignedBigInteger('kombinasi_detail_id');   // FK ke tabel kombinasi_detail

            // PK ruangan berupa string
            $t->string('ruangan_id');
            $t->foreign('ruangan_id')
                ->references('id_ruangan')
                ->on('ruangan')
                ->cascadeOnDelete();

            $t->foreignId('timeslot_id')
                ->constrained('timeslots')
                ->cascadeOnDelete();

            $t->string('hari');   // Senin ‑ Jumat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_tables');
    }
};

