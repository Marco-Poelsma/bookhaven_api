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
            $table->string('genre');
            $table->integer('nPages')
            ->unsigned();
            $table->enum('status', ['available', 'reading', 'finished']);
            $table->text('description')
            ->nullable();
            $table->foreignId('added_by')
            ->constrained(
                table: 'users', indexName: 'id'
            )
            ->nullable()
            ->cascadeOnUpdate()
            ->nullOnDelete();

            $table->foreignId('borrowed_by')
            ->constrained(
                table: 'users', indexName: 'id'
            )
            ->nullable()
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
