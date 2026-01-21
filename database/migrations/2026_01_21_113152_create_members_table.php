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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Relasi ke users
            $table->string('nis')->unique()->nullable(); // Nullable karena Admin mungkin tidak punya NIS
            $table->string('class')->nullable(); // Contoh: XI RPL A
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true); // Untuk disable member
            $table->timestamp('banned_until')->nullable(); // Temporary ban (null = tidak dibanned)
            $table->text('ban_reason')->nullable(); // Alasan banned
            $table->timestamps();
            
            // Index untuk query performa
            $table->index('nis');
            $table->index('user_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
