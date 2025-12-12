<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add/align columns per SPRINT 1 specification
        Schema::table('seller_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('seller_profiles', 'store_description')) {
                $table->text('store_description')->nullable()->after('store_name');
            }
            if (!Schema::hasColumn('seller_profiles', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('store_description');
            }
            if (!Schema::hasColumn('seller_profiles', 'postal_code')) {
                $table->string('postal_code')->nullable()->after('country');
            }
            if (!Schema::hasColumn('seller_profiles', 'ktp_number')) {
                $table->string('ktp_number')->nullable()->unique()->after('postal_code');
            }
            if (!Schema::hasColumn('seller_profiles', 'ktp_file_path')) {
                $table->string('ktp_file_path')->nullable()->after('ktp_number');
            }
            if (!Schema::hasColumn('seller_profiles', 'npwp_number')) {
                $table->string('npwp_number')->nullable()->after('ktp_file_path');
            }
            if (!Schema::hasColumn('seller_profiles', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('npwp_number');
            }
            if (!Schema::hasColumn('seller_profiles', 'bank_account_number')) {
                $table->string('bank_account_number')->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('seller_profiles', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('bank_account_number');
            }
            // Ensure verified_at exists per spec (nullable timestamp)
            if (!Schema::hasColumn('seller_profiles', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            foreach ([
                'store_description', 'phone_number', 'ktp_number', 'ktp_file_path',
                'npwp_number', 'bank_name', 'bank_account_number', 'is_active', 'verified_at',
            ] as $col) {
                if (Schema::hasColumn('seller_profiles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};