<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('verification_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('verification_tokens', 'type')) {
                $table->enum('type', ['email_verification', 'account_activation'])->default('email_verification')->after('token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('verification_tokens', function (Blueprint $table) {
            if (Schema::hasColumn('verification_tokens', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};