<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depuzzle_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')
                ->unique()
                ->constrained('depuzzle_game_sessions')
                ->cascadeOnDelete();
            $table->string('full_name', 120);
            $table->string('phone_number', 32);
            $table->string('email', 180)->nullable();
            $table->foreignId('reward_piece_id')
                ->nullable()
                ->constrained('depuzzle_pieces')
                ->nullOnDelete();
            $table->timestamps();

            $table->index('phone_number');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depuzzle_leads');
    }
};
