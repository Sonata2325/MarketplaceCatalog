<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'seller_profile_id')) {
                $table->foreignId('seller_profile_id')->nullable()->constrained('seller_profiles')->nullOnDelete()->after('id');
            }
            if (!Schema::hasColumn('products', 'weight')) {
                $table->unsignedInteger('weight')->default(0)->after('stock');
            }
            if (!Schema::hasColumn('products', 'condition')) {
                $table->string('condition', 10)->default('new')->after('weight');
            }
            if (!Schema::hasColumn('products', 'min_order')) {
                $table->unsignedInteger('min_order')->default(1)->after('condition');
            }
            if (!Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('min_order');
            }
            if (!Schema::hasColumn('products', 'view_count')) {
                $table->unsignedInteger('view_count')->default(0)->after('is_active');
            }
            if (!Schema::hasColumn('products', 'sold_count')) {
                $table->unsignedInteger('sold_count')->default(0)->after('view_count');
            }
            if (!Schema::hasColumn('products', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['seller_profile_id','weight','condition','min_order','is_active','view_count','sold_count'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (Schema::hasColumn('products', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};