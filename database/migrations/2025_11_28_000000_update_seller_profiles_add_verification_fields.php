<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_profiles', 'rt')) {
                $table->string('rt')->nullable()->after('address');
            }
            if (!Schema::hasColumn('seller_profiles', 'rw')) {
                $table->string('rw')->nullable()->after('rt');
            }
            if (!Schema::hasColumn('seller_profiles', 'kelurahan')) {
                $table->string('kelurahan')->nullable()->after('rw');
            }
            if (!Schema::hasColumn('seller_profiles', 'approval_status')) {
                $table->string('approval_status', 20)->default('pending')->after('verified_at');
            }
            if (!Schema::hasColumn('seller_profiles', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('approval_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            foreach (['rt','rw','kelurahan','approval_status','rejection_reason'] as $col) {
                if (Schema::hasColumn('seller_profiles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

