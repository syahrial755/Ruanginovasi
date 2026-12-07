<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idea_tags', function (Blueprint $table) {
            $table->foreignId('id_ide')->constrained('ideas', 'id_ide')->cascadeOnDelete();
            $table->foreignId('id_tag')->constrained('tags', 'id_tag')->cascadeOnDelete();

            $table->primary(['id_ide', 'id_tag']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idea_tags');
    }
};
