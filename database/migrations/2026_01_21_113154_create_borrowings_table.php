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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();

            $table->date('borrow_date');
            $table->date('due_date'); // Batas waktu kembali
            $table->date('return_date')->nullable(); // Jika null = belum kembali
            
            // Status peminjaman: borrowed (sedang dipinjam), returned (sudah dikembalikan), lost (hilang), damaged (rusak)
            $table->enum('status', ['borrowed', 'returned', 'lost', 'damaged'])->default('borrowed');

            // Denda & Catatan
            $table->integer('fine_amount')->default(0); // Nominal denda (otomatis dari rule sistem)
            $table->text('notes')->nullable(); // Catatan kondisi buku saat pinjam/kembali
            
            // Siapa petugas yang memproses (untuk audit trail)
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            
            // Index untuk query performa
            $table->index(['user_id', 'status']);
            $table->index(['book_id', 'status']);
            $table->index('return_date'); // Untuk query buku yang belum dikembalikan
            
            // Constraints: due_date harus >= borrow_date, return_date harus >= borrow_date (ditangani di Model)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
