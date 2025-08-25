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
        Schema::table('ruangan', function (Blueprint $t) {
            if (!Schema::hasColumn('ruangan', 'kapasitas')) {
                $t->unsignedSmallInteger('kapasitas')
                ->default(40)
                ->after('lantai');
            }
            if (!Schema::hasColumn('ruangan', 'is_lab')) {
                $t->boolean('is_lab')
                ->default(false)
                ->after('kapasitas');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ruangan', function (Blueprint $t) {
            $t->dropColumn(['kapasitas', 'is_lab']);
        });

    }
};
