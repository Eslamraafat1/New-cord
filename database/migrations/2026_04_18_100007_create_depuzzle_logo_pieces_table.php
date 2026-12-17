<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depuzzle_logo_pieces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')
                ->constrained('depuzzle_campaigns')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('position'); // 1, 2, 3
            $table->string('asset_path', 255);
            $table->boolean('is_missing')->default(false);
            $table->timestamps();

            $table->unique(['campaign_id', 'position']);
            $table->index(['campaign_id', 'is_missing']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depuzzle_logo_pieces');
    }
};
