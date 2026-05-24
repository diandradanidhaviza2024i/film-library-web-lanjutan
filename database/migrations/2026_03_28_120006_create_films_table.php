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
    Schema::create('films', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description'); // Untuk Sinopsis
        $table->string('cast')->nullable(); // Untuk Pemeran
        $table->year('release_year');
        $table->decimal('rating', 3, 1)->nullable(); // contoh: 8.5
        $table->string('poster_path')->nullable();
        $table->foreignId('genre_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

};
