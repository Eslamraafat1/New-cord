<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactUsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contact_us', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name',80);
            $table->string('phone',25);
            $table->string('email',150)->nullable();
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            $table->string('resume')->nullable();
            $table->boolean('show')->default(1)->comment('1 => NEW | 2 => SHOWED');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contact_us');
    }
}
