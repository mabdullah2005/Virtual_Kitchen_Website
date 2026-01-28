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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id('rid')->autoIncrement();
            $table->timestamps();
            $table->string('name', 50);
            $table->string('description', 300)->nullable();
            $table->enum('type', ['French', 'Italian', 'Chinese', 'Indian', 'Mexican', 'Others']);
            $table->integer('Cookingtime')->nullable();
            $table->string('ingredients', 1000)->nullable();
            $table->string('instructions', 1000)->nullable();
            $table->string('image',200)->nullable();
            $table->unsignedBigInteger('uid');

            $table->foreign('uid')->references('uid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
