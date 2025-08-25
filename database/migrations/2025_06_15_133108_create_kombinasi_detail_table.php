<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKombinasiDetailTable extends Migration
{
    public function up()
    {
        Schema::create('kombinasi_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kombinasi_jadwal_id');
            $table->unsignedBigInteger('id_matakuliah');
            $table->string('kelas');
            $table->unsignedBigInteger('id_dosen');
            $table->timestamps();

            // Foreign key untuk header kombinasi
            $table->foreign('kombinasi_jadwal_id')
                  ->references('id')->on('kombinasi_jadwal')
                  ->onDelete('cascade');

            // Pastikan tabel matakuliah dan dosen sudah ada sesuai dengan primary key yang digunakan
            $table->foreign('id_matakuliah')
                  ->references('id_matakuliah')->on('matakuliah')
                  ->onDelete('cascade');

            $table->foreign('id_dosen')
                  ->references('id_dosen')->on('dosen')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kombinasi_detail');
    }
}
