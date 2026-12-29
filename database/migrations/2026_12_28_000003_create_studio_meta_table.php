<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Search-engine title and description of pages that have no record of their own (home, contact...).
        // Null = the wording written in the page.
        Schema::create('studio_meta', function (Blueprint $table) {
            $table->char('path_hash', 40)->primary();
            $table->text('path');
            $table->text('title')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_meta');
    }
};
