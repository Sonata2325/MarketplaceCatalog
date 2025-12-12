<?php

namespace Tests\Unit\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_by_category(): void
    {
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $user = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        $seller = SellerModel::create(['user_id' => $user->id, 'store_name' => 'Toko', 'slug' => 'toko', 'is_active' => true]);
        Product::create(['seller_id' => $seller->id,'category_id' => $cat->id,'name' => 'Produk','slug' => 'produk','description' => str_repeat('z',60),'price' => 100,'stock' => 1,'weight' => 10,'condition' => 'new','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0]);

        $service = app(AnalyticsService::class);
        $data = $service->getProductsByCategory();
        $this->assertNotEmpty($data['labels']);
        $this->assertNotEmpty($data['values']);
    }
}
