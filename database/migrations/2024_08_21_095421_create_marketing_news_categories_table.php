<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketingNewsCategoriesTable extends Migration
{
    public function up()
    {
        Schema::create('marketing_news_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en'); // English name
            $table->string('name_ar'); // Arabic name
            $table->string('meta_title_en')->nullable(); // Add this column
            $table->string('meta_title_ar')->nullable(); // Add this column
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marketing_news_categories');
    }
}
