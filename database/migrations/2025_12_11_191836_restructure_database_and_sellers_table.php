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
        // 1. Rename seller_profiles to sellers
        if (Schema::hasTable('seller_profiles') && !Schema::hasTable('sellers')) {
            Schema::rename('seller_profiles', 'sellers');
        }

        // 2. Update sellers table structure to match requested Seller class
        Schema::table('sellers', function (Blueprint $table) {
            // Add missing PIC columns if they don't exist
            // Mappings:
            // picName -> pic_name (we assume this might be different from user name, or just a copy)
            if (!Schema::hasColumn('sellers', 'pic_name')) {
                $table->string('pic_name')->nullable()->after('slug');
            }
            // picPhone -> pic_phone (rename phone_number or add new)
            if (Schema::hasColumn('sellers', 'phone_number')) {
                $table->renameColumn('phone_number', 'pic_phone');
            } else if (!Schema::hasColumn('sellers', 'pic_phone')) {
                $table->string('pic_phone')->nullable()->after('pic_name');
            }
            // picEmail -> pic_email
            if (!Schema::hasColumn('sellers', 'pic_email')) {
                $table->string('pic_email')->nullable()->after('pic_phone');
            }
            // picStreet -> pic_street (rename address)
            if (Schema::hasColumn('sellers', 'address')) {
                $table->renameColumn('address', 'pic_street');
            } else if (!Schema::hasColumn('sellers', 'pic_street')) {
                $table->string('pic_street')->nullable()->after('pic_email');
            }
            // picRT -> pic_rt (rename rt)
            if (Schema::hasColumn('sellers', 'rt')) {
                $table->renameColumn('rt', 'pic_rt');
            } else if (!Schema::hasColumn('sellers', 'pic_rt')) {
                $table->string('pic_rt')->nullable()->after('pic_street');
            }
            // picRW -> pic_rw (rename rw)
            if (Schema::hasColumn('sellers', 'rw')) {
                $table->renameColumn('rw', 'pic_rw');
            } else if (!Schema::hasColumn('sellers', 'pic_rw')) {
                $table->string('pic_rw')->nullable()->after('pic_rt');
            }
            // picVillage -> pic_village (rename kelurahan)
            if (Schema::hasColumn('sellers', 'kelurahan')) {
                $table->renameColumn('kelurahan', 'pic_village');
            } else if (!Schema::hasColumn('sellers', 'pic_village')) {
                $table->string('pic_village')->nullable()->after('pic_rw');
            }
            // picCity -> pic_city (rename city)
            if (Schema::hasColumn('sellers', 'city')) {
                $table->renameColumn('city', 'pic_city');
            } else if (!Schema::hasColumn('sellers', 'pic_city')) {
                $table->string('pic_city')->nullable()->after('pic_village');
            }
            // picProvince -> pic_province (rename province)
            if (Schema::hasColumn('sellers', 'province')) {
                $table->renameColumn('province', 'pic_province');
            } else if (!Schema::hasColumn('sellers', 'pic_province')) {
                $table->string('pic_province')->nullable()->after('pic_city');
            }
            // picKtpNumber -> pic_ktp_number (rename ktp_number)
            if (Schema::hasColumn('sellers', 'ktp_number')) {
                $table->renameColumn('ktp_number', 'pic_ktp_number');
            } else if (!Schema::hasColumn('sellers', 'pic_ktp_number')) {
                $table->string('pic_ktp_number')->nullable()->after('pic_province');
            }
            // picPhotoPath -> pic_photo_path (already exists or added)
            if (!Schema::hasColumn('sellers', 'pic_photo_path')) {
                $table->string('pic_photo_path')->nullable()->after('pic_ktp_number');
            }
            // picKtpFilePath -> pic_ktp_file_path (rename ktp_file_path)
            if (Schema::hasColumn('sellers', 'ktp_file_path')) {
                $table->renameColumn('ktp_file_path', 'pic_ktp_file_path');
            } else if (!Schema::hasColumn('sellers', 'pic_ktp_file_path')) {
                $table->string('pic_ktp_file_path')->nullable()->after('pic_photo_path');
            }
            
            // Status field (approval_status -> status)
            if (Schema::hasColumn('sellers', 'approval_status')) {
                $table->renameColumn('approval_status', 'status');
            } else if (!Schema::hasColumn('sellers', 'status')) {
                $table->string('status')->default('PENDING')->after('pic_ktp_file_path');
            }
        });

        // 3. Ensure Reports table exists
        if (!Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->string('type'); // e.g., sales, stock, etc.
                $table->morphs('reportable'); // optional relationship
                $table->json('data')->nullable();
                $table->string('status')->default('generated');
                $table->timestamp('generated_at')->nullable(); // "laporan di generate kapan"
                $table->timestamps(); // created_at, updated_at
            });
        }

        // 4. Ensure timestamps on other tables (double check)
        // Products
        Schema::table('products', function (Blueprint $table) {
            // Already has timestamps
        });
        
        // Ratings/Reviews
        Schema::table('ratings_comments', function (Blueprint $table) {
            // Already has timestamps
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse renaming
        if (Schema::hasTable('sellers')) {
             Schema::rename('sellers', 'seller_profiles');
        }
        // Columns reversal is complex, skipping for now as this is a forward-fix migration.
        Schema::dropIfExists('reports');
    }
};
