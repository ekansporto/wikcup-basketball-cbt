<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ms_teams', function (Blueprint $table) {
            $table->string('kategori', 20)->default('Putra')->after('nama_tim');
        });
    }

    public function down(): void
    {
        Schema::table('ms_teams', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
