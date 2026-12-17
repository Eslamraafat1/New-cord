<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depuzzle_game_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_uuid')->unique();
            $table->foreignId('campaign_id')
                ->constrained('depuzzle_campaigns')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('attempts_used')->default(0);
            $table->enum('status', ['in_progress', 'reward_accepted', 'exhausted'])->default('in_progress');
            $table->foreignId('accepted_piece_id')
                ->nullable()
                ->constrained('depuzzle_pieces')
                ->nullOnDelete();
            $table->char('ip_hash', 64)->nullable();
            $table->char('user_agent_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['campaign_id', 'status']);
            $table->index('ip_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depuzzle_game_sessions');
    }
};
