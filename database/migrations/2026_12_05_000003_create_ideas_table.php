<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ideas', function (Blueprint $table) {
            $table->id('id_ide');
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_kategori')->constrained('categories', 'id_kategori')->restrictOnDelete();
            $table->string('judul', 150);
            $table->string('slug', 180)->unique();
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->enum('status', ['pending', 'published', 'rejected'])->default('pending')->index();
            $table->unsignedInteger('jumlah_view')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ideas');
    }
};
