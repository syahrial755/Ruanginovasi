<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id('id_bookmark');
            $table->foreignId('id_user')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_ide')->constrained('ideas', 'id_ide')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['id_user', 'id_ide']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
