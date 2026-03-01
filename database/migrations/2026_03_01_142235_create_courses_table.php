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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel users (instructor yang membuat kursus)
            // cascadeOnDelete = jika user dihapus, kursusnya ikut terhapus
            $table->foreignId('instructor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');                      // Judul kursus
            $table->string('slug')->unique();             // URL-friendly: "laravel-12-masterclass"
            $table->text('description')->nullable();       // Deskripsi (opsional)
            $table->decimal('price', 10, 2)->default(0);  // Harga (10 digit, 2 desimal)
            $table->timestamp('published_at')->nullable(); // null = draft, ada tanggal = published

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
