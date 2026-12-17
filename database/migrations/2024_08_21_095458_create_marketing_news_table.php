<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketingNewsTable extends Migration
{
    public function up()
    {
        Schema::create('marketing_news', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('description_en');
            $table->string('description_ar');
            $table->text('content_en');
            $table->text('content_ar');
            $table->string('meta_title_en')->nullable(); // Add this column
            $table->string('meta_title_ar')->nullable(); // Add this column
            $table->string('image')->nullable();
            $table->string('alt_image_en')->nullable(); // Add this column
            $table->string('alt_image_ar')->nullable(); // Add this column
            $table->string('slug_en')->unique();
            $table->string('slug_ar')->unique();
            $table->text('meta_description_en')->nullable(); // Add this column
            $table->text('meta_description_ar')->nullable(); // Add this column
            $table->foreignId('category_id')->constrained('marketing_news_categories')->onDelete('cascade');
            $table->boolean('is_published')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marketing_news');
    }
}

