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
        Schema::create('mvp_race_states', function (Blueprint $table) {
            $table->string('race_key', 16)->primary();
            $table->foreignId('leader_player_id')
                ->nullable()
                ->constrained('ms_players', 'id_player')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mvp_race_states');
    }
};
