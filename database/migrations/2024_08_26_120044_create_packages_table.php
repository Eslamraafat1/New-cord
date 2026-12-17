<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->integer('number')->unique();
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('header_content_en');
            $table->text('header_content_ar');
            $table->json('features_en');
            $table->json('features_ar');
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('package_categories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
