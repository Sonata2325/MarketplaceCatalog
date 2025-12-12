<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Remove sku and min_order from products
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'sku')) {
                // Drop index if exists (SQLite might need this explicit drop)
                try {
                    $table->dropUnique('products_sku_unique');
                } catch (\Exception $e) {
                    // Ignore
                }
                $table->dropColumn('sku');
            }
            if (Schema::hasColumn('products', 'min_order')) {
                $table->dropColumn('min_order');
            }
        });

        // 2. Add pic_district to sellers
        Schema::table('sellers', function (Blueprint $table) {
            if (!Schema::hasColumn('sellers', 'pic_district')) {
                $table->string('pic_district')->nullable()->after('pic_city');
            }
        });

        // 3. Add province to ratings_comments (plural)
        Schema::table('ratings_comments', function (Blueprint $table) {
            if (!Schema::hasColumn('ratings_comments', 'province')) {
                $table->string('province')->nullable()->after('rating');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable();
            $table->integer('min_order')->default(1);
        });

        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn('pic_district');
        });

        Schema::table('ratings_comments', function (Blueprint $table) {
            $table->dropColumn('province');
        });
    }
};
