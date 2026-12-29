<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Inventory: every distinct text the site renders, and where it comes from.
        Schema::create('studio_texts', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->char('hash', 40);
            $table->longText('original');
            $table->string('source', 10);          // db | lang | code
            $table->text('source_ref')->nullable(); // JSON list of table/id/column or lang keys
            $table->timestamps();
            $table->unique(['locale', 'hash']);
            $table->index('source');
        });

        Schema::create('studio_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('text_id')->constrained('studio_texts')->cascadeOnDelete();
            $table->char('path_hash', 40);
            $table->text('path');
            $table->unsignedInteger('nth');         // nth time this text appears on the page
            $table->unsignedInteger('position');    // order on the page
            $table->string('kind', 60);             // text:h2, attr:alt, json:name ...
            $table->index(['path_hash', 'position']);
        });

        // Edits. The original always stays in the code; removing the row restores it.
        Schema::create('studio_overrides', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->char('hash', 40);
            $table->char('path_hash', 40)->default('*'); // '*' = everywhere
            $table->text('path')->nullable();
            $table->unsignedInteger('nth')->default(0);  // 0 = every occurrence
            $table->longText('original');
            $table->longText('draft')->nullable();
            $table->longText('published')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
            $table->unique(['locale', 'hash', 'path_hash', 'nth'], 'studio_override_target');
        });

        Schema::create('studio_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->char('hash', 40);
            $table->char('path_hash', 40);
            $table->unsignedInteger('nth');
            $table->string('action', 20); // draft | publish | restore
            $table->longText('before')->nullable();
            $table->longText('after')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['locale', 'hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_revisions');
        Schema::dropIfExists('studio_overrides');
        Schema::dropIfExists('studio_occurrences');
        Schema::dropIfExists('studio_texts');
    }
};
