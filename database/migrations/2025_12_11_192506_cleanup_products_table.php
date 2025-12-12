<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop index first to avoid SQLite error
            try {
                $table->dropIndex(['seller_id', 'category_id']);
            } catch (\Exception $e) {
                // Ignore if index doesn't exist
            }

            // Drop old user seller_id if exists
            if (Schema::hasColumn('products', 'seller_id')) {
                // Check for foreign key existence before dropping? 
                // Laravel usually handles dropForeign if we know the name.
                // Standard naming: products_seller_id_foreign
                try {
                    $table->dropForeign(['seller_id']);
                } catch (\Exception $e) {
                    // Ignore if FK doesn't exist
                }
                $table->dropColumn('seller_id');
            }

            // Rename seller_profile_id to seller_id
            if (Schema::hasColumn('products', 'seller_profile_id')) {
                try {
                    $table->dropForeign(['seller_profile_id']);
                } catch (\Exception $e) {
                    // Ignore
                }
                $table->renameColumn('seller_profile_id', 'seller_id');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            // Add FK to sellers table
            // Note: 'sellers' table must exist (renamed from seller_profiles)
            $table->foreign('seller_id')->references('id')->on('sellers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Revert is complex, skipping for now as this is a cleanup
    }
};
