<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->foreignId('id_follower')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_following')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['id_follower', 'id_following']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
