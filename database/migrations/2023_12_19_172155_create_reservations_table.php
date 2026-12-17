<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 80);
            $table->string('email', 150);
            $table->string('phone', 20);
            $table->date('travel_date')->nullable();
            $table->date('return_date')->nullable();
            $table->integer('people');
            $table->text('message');
            $table->string('hotel_name');
            $table->boolean('show')->default(1)->comment('1 => NEW | 2 => SHOWED');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
