<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depuzzle_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')
                ->constrained('depuzzle_game_sessions')
                ->cascadeOnDelete();
            $table->foreignId('piece_id')
                ->constrained('depuzzle_pieces')
                ->cascadeOnDelete();
            $table->enum('outcome', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->unsignedTinyInteger('discount_snapshot')->nullable();
            $table->string('bonus_snapshot', 32)->nullable();
            $table->timestamps();

            $table->index(['game_session_id', 'outcome']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depuzzle_attempts');
    }
};
