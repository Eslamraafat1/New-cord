<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depuzzle_pieces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')
                ->constrained('depuzzle_campaigns')
                ->cascadeOnDelete();
            $table->string('label', 64);
            $table->unsignedTinyInteger('discount_percentage')->default(0);
            $table->enum('bonus_type', ['none', 'video', 'ebook', 'coupon', 'free_service'])->default('none');
            $table->json('bonus_payload')->nullable();
            $table->string('asset_path', 255)->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['campaign_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depuzzle_pieces');
    }
};
