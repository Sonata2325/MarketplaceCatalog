<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\SellerStatus;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Str;

class SellerModel extends Model
{
    use HasFactory;

    protected $table = 'sellers';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'store_name',
        'slug',
        'store_description',
        'pic_name',
        'pic_phone', // mapped from phone_number
        'pic_email',
        'pic_street', // mapped from address
        'pic_rt', // mapped from rt
        'pic_rw', // mapped from rw
        'pic_village', // mapped from kelurahan
        'pic_district', // Kecamatan
        'pic_city', // mapped from city
        'pic_province', // mapped from province
        'postal_code',
        'pic_ktp_number', // mapped from ktp_number
        'pic_ktp_file_path', // mapped from ktp_file_path
        'pic_photo_path',
        'npwp_number',
        'bank_name',
        'bank_account_number',
        'is_active',
        'verified_at',
        'status', // mapped from approval_status
        'rejection_reason',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'is_active' => 'boolean',
        // 'status' => SellerStatus::class, // casting to enum if PHP 8.1+
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Static method for registration logic as requested
    public static function register(array $data): bool
    {
        // This is a simplified version of the logic in Controller
        // In a real app, you might want to wrap this in transaction
        // But since the Controller handles the transaction and user creation,
        // we might just handle the SellerModel creation here.
        // However, the user asked for `register(data: array): bool`.
        
        try {
            // Assume $data contains all necessary fields including user_id if already created
            // Or handle full registration including User creation if intended.
            // Given "register(data: array): bool", let's assume it creates the SellerModel record.
            
            $slug = Str::slug($data['storeName'] ?? $data['store_name']);
            // Ensure unique slug logic here if needed
            
            self::create([
                'user_id' => $data['user_id'],
                'store_name' => $data['storeName'] ?? $data['store_name'],
                'slug' => $slug,
                'store_description' => $data['storeDescription'] ?? $data['store_description'] ?? null,
                'pic_name' => $data['picName'] ?? $data['pic_name'],
                'pic_phone' => $data['picPhone'] ?? $data['pic_phone'],
                'pic_email' => $data['picEmail'] ?? $data['pic_email'],
                'pic_street' => $data['picStreet'] ?? $data['pic_street'],
                'pic_rt' => $data['picRT'] ?? $data['pic_rt'],
                'pic_rw' => $data['picRW'] ?? $data['pic_rw'],
                'pic_village' => $data['picVillage'] ?? $data['pic_village'],
                'pic_district' => $data['picDistrict'] ?? $data['pic_district'] ?? null,
                'pic_city' => $data['picCity'] ?? $data['pic_city'],
                'pic_province' => $data['picProvince'] ?? $data['pic_province'],
                'pic_ktp_number' => $data['picKtpNumber'] ?? $data['pic_ktp_number'],
                'pic_ktp_file_path' => $data['picKtpFilePath'] ?? $data['pic_ktp_file_path'] ?? null,
                'pic_photo_path' => $data['picPhotoPath'] ?? $data['pic_photo_path'] ?? null,
                'status' => SellerStatus::PENDING->value,
                'is_active' => false,
            ]);
            
            return true;
        } catch (\Exception $e) {
            // Log error
            return false;
        }
    }

    public static function batal(array $data): bool
    {
        // Cancel registration logic
        return true;
    }

    // Find by ID and return array
    public static function find($id, $columns = ['*']): array
    {
        // Use query() to avoid recursion if we were overriding a real static method,
        // but since find is magic, this defines it. 
        // We must call the eloquent find via query builder.
        $seller = static::query()->find($id, $columns);
        return $seller ? $seller->toArray() : [];
    }

    // findAll alias
    public static function findAll(): array
    {
        return self::all()->toArray();
    }
}
