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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('category');
            $table->integer('pages')
            ->unsigned();
            $table->enum('status', ['available', 'reading', 'finished']);
            $table->text('description')
            ->nullable();
            $table->unsignedBigInteger('added_by')
            ->nullable();
            $table->unsignedBigInteger('borrowed_by')
            ->nullable();
            
            
            $table->foreign('added_by')->references('id')->on('users')
            ->cascadeOnUpdate()
            ->nullOnDelete();
            $table->foreign('borrowed_by')->references('id')->on('users')
            ->cascadeOnUpdate()
            ->nullOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
