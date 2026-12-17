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
        Schema::create('leads', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 80);
            $table->string('phone', 20);
            $table->string('product')->nullable();
            $table->string('email', 150)->nullable();
            $table->string('address')->nullable();
            $table->text('message')->nullable();
            $table->boolean('show')->default(1)->comment('1 => NEW | 2 => SHOWED');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
