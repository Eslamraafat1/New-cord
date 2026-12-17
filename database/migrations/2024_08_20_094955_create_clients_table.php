<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('image');
            $table->string('alt_image_ar')->nullable(); // Alt text in Arabic
            $table->string('alt_image_en')->nullable(); // Alt text in English
            $table->string('slug_ar')->unique();
            $table->string('slug_en')->unique();
            $table->text('meta_description_ar')->nullable(); // Meta description in Arabic
            $table->text('meta_description_en')->nullable(); // Meta description in English
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
