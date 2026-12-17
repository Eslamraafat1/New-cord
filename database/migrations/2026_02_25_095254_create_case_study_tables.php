<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // جدول الـ Case Study
        Schema::create('case_study', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('header_image');
            $table->text('content_ar');
            $table->text('content_en');
            $table->string('youtube_link')->nullable();
            $table->string('tiktok_link')->nullable();
            $table->timestamps();
        });

        Schema::create('case_study_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_id')->constrained('case_study')->onDelete('cascade');
            $table->string('image_path');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('case_study_images');
        Schema::dropIfExists('case_study');
    }
};
