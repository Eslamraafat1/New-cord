<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title_en'); // English title
            $table->string('title_ar'); // Arabic title
            $table->string('description_en'); // English description
            $table->string('description_ar'); // Arabic description
            $table->text('content_en'); // English content
            $table->text('content_ar'); // Arabic content
            $table->string('image')->nullable();
            $table->string('meta_title_en')->nullable(); // Add this column
            $table->string('meta_title_ar')->nullable(); // Add this column
            $table->string('alt_image_en')->nullable(); // Add alt image for English
            $table->string('alt_image_ar')->nullable(); // Add alt image for Arabic
            $table->string('slug_en')->unique(); // Add slug for English
            $table->string('slug_ar')->unique(); // Add slug for Arabic
            $table->text('meta_description_en')->nullable(); // Add meta description for English
            $table->text('meta_description_ar')->nullable(); // Add meta description for Arabic
            $table->foreignId('category_id')->constrained('news_categories')->onDelete('cascade');
            $table->boolean('is_published')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('news');
    }
}
