<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_pages', function (Blueprint $table) {
            $table->char('path_hash', 40)->primary();
            $table->text('path');
            $table->string('locale', 5);
            $table->text('title');
            $table->char('pair_hash', 40)->nullable()->index(); // same page in the other language
        });

        // Which text on the Arabic page says the same thing as which text on the English page.
        Schema::create('studio_pairs', function (Blueprint $table) {
            $table->unsignedBigInteger('occurrence_id')->primary();
            $table->unsignedBigInteger('pair_occurrence_id');
            $table->foreign('occurrence_id')->references('id')->on('studio_occurrences')->cascadeOnDelete();
            $table->foreign('pair_occurrence_id')->references('id')->on('studio_occurrences')->cascadeOnDelete();
        });

        Schema::table('studio_texts', function (Blueprint $table) {
            $table->unsignedBigInteger('pair_id')->nullable()->index(); // most common counterpart
        });
    }

    public function down(): void
    {
        Schema::table('studio_texts', fn (Blueprint $table) => $table->dropColumn('pair_id'));
        Schema::dropIfExists('studio_pairs');
        Schema::dropIfExists('studio_pages');
    }
};
