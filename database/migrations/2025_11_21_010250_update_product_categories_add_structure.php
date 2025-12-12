<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('product_categories', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->constrained('product_categories')->nullOnDelete()->after('id');
            }
            if (!Schema::hasColumn('product_categories', 'icon_path')) {
                $table->string('icon_path')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('product_categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('icon_path');
            }
            if (!Schema::hasColumn('product_categories', 'order')) {
                $table->integer('order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            foreach (['parent_id','icon_path','is_active','order'] as $col) {
                if (Schema::hasColumn('product_categories', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};