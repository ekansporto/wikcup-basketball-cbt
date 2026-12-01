<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tr_matches', function (Blueprint $table) {
            $table->unsignedBigInteger('team_a_id')->nullable()->change();
            $table->unsignedBigInteger('team_b_id')->nullable()->change();
            $table->string('kategori', 20)->default('Putra')->after('team_b_id');
            $table->string('babak', 50)->nullable()->after('kategori'); // perempat_final, semifinal, final, juara_3
            $table->unsignedInteger('bracket_order')->nullable()->after('babak');
            $table->unsignedBigInteger('next_match_id')->nullable()->after('bracket_order');
            $table->string('next_slot', 10)->nullable()->after('next_match_id'); // team_a, team_b

            $table->foreign('next_match_id')->references('id_match')->on('tr_matches')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tr_matches', function (Blueprint $table) {
            $table->dropForeign(['next_match_id']);
            $table->dropColumn(['kategori', 'babak', 'bracket_order', 'next_match_id', 'next_slot']);
        });
    }
};
