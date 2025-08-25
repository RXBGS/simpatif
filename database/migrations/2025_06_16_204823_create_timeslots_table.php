<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timeslots', function (Blueprint $t) {
            $t->id();                         // PK autoincrement
            $t->string('kode');               // JP1 … JP15
            $t->tinyInteger('jam_ke');        // 1 … 15
            $t->time('mulai');
            $t->time('selesai');
            $t->boolean('is_break')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeslots');
    }
};
