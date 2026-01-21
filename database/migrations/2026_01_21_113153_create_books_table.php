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
            $table->string('book_code')->unique(); // Kode inventaris perpustakaan
            $table->string('title');
            $table->string('author');
            $table->string('publisher'); // Penerbit
            $table->unsignedSmallInteger('publication_year'); // Tahun terbit (fleksibel)
            $table->text('description')->nullable(); // Deskripsi buku
            $table->string('category')->nullable(); // Kategori/Genre
            $table->unsignedInteger('stock')->default(0); // Jumlah total stok
            $table->unsignedInteger('available_stock')->default(0); // Jumlah tersedia untuk dipinjam
            $table->timestamps();

            // Index untuk query performa
            $table->index('category');
            $table->index('book_code');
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
