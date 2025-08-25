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
        Schema::create('jamperkuliahan', function (Blueprint $table) {
            $table->id('id_jam');
            $table->string('kode', 10);
            $table->integer('jam_ke');
            $table->string('waktu', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jamperkuliahan');
    }
};
