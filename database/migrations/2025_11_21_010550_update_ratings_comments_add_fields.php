<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ratings_comments', function (Blueprint $table) {
            if (!Schema::hasColumn('ratings_comments', 'is_approved')) {
                $table->boolean('is_approved')->default(true)->after('comment');
            }
            if (!Schema::hasColumn('ratings_comments', 'helpful_count')) {
                $table->unsignedInteger('helpful_count')->default(0)->after('is_approved');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ratings_comments', function (Blueprint $table) {
            if (Schema::hasColumn('ratings_comments', 'helpful_count')) {
                $table->dropColumn('helpful_count');
            }
            if (Schema::hasColumn('ratings_comments', 'is_approved')) {
                $table->dropColumn('is_approved');
            }
        });
    }
};

