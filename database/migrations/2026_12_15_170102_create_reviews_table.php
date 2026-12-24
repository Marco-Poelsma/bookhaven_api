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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->enum('stars', [0.0, 0.5, 1.0, 1.5, 2.0, 2.5, 3.0, 3.5, 4.0, 4.5, 5.0]);
            $table->unsignedBigInteger('book_id')
            ->nullable();
            
            $table->unsignedBigInteger('user_id')
            ->nullable();

            $table->foreign('book_id')
            ->references('id')->on('books')
            ->noActionOnUpdate()
            ->noActionOnDelete();

            $table->foreign('user_id')
            ->references('id')->on('users')
            ->noActionOnUpdate()
            ->noActionOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
