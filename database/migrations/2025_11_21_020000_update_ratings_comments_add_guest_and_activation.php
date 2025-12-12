<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ratings_comments', function (Blueprint $table) {
            if (!Schema::hasColumn('ratings_comments', 'guest_name')) {
                $table->string('guest_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('ratings_comments', 'guest_email')) {
                $table->string('guest_email')->nullable()->after('guest_name');
            }
            if (!Schema::hasColumn('ratings_comments', 'guest_phone')) {
                $table->string('guest_phone')->nullable()->after('guest_email');
            }
            if (!Schema::hasColumn('ratings_comments', 'activation_token')) {
                $table->string('activation_token')->nullable()->index()->after('helpful_count');
            }
            if (!Schema::hasColumn('ratings_comments', 'activated_at')) {
                $table->timestamp('activated_at')->nullable()->after('activation_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ratings_comments', function (Blueprint $table) {
            foreach (['guest_name','guest_email','guest_phone','activation_token','activated_at'] as $col) {
                if (Schema::hasColumn('ratings_comments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

