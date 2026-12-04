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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->json('data');
            $table->string('event_key', 191);
            $table->foreignId('related_match_id')->nullable()->constrained('tr_matches', 'id_match')->cascadeOnDelete();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['notifiable_type', 'notifiable_id', 'event_key'],
                'notifications_recipient_event_unique'
            );
            $table->index(['notifiable_id', 'read_at'], 'notifications_recipient_read_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
