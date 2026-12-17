<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMethodologiesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('methodologies', function (Blueprint $table) {
            $table->id();
            $table->string('title_en'); // English title
            $table->string('title_ar'); // Arabic title
            $table->string('slug_en'); // English title
            $table->string('slug_ar'); // Arabic title
            $table->text('meta_description_en')->nullable(); // English description
            $table->text('meta_description_ar')->nullable(); // Arabic description
            $table->text('description_en')->nullable(); // English description
            $table->text('description_ar')->nullable(); // Arabic description
            $table->string('image')->nullable();
            $table->string('alt_text_en')->nullable();
            $table->string('alt_text_ar')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('methodologies');
    }
}
