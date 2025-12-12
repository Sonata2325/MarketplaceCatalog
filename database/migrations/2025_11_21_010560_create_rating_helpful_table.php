<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_helpful', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rating_comment_id')->constrained('ratings_comments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['rating_comment_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_helpful');
    }
};

