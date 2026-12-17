<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSlidersTable extends Migration
{
    public function up()
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title_en', 100); // Title in English
            $table->string('title_ar', 100); // Title in Arabic
            $table->text('description_en')->nullable(); // Description in English
            $table->text('description_ar')->nullable(); // Description in Arabic
            $table->string('link')->nullable();
            $table->tinyInteger('type')->default(1)->comment('1 => For Image | 2 => For Video');
            $table->string('alt_image_en')->nullable(); // Alt text in English
            $table->string('alt_image_ar')->nullable(); // Alt text in Arabic
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sliders');
    }
}
