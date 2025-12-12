<?php

namespace Tests\Unit\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Models\User;
use App\Services\FilterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function seedProducts(): void
    {
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $sellerUser = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        $seller = SellerModel::create(['user_id' => $sellerUser->id, 'store_name' => 'Toko', 'slug' => 'toko', 'is_active' => true, 'pic_city' => 'Jakarta', 'pic_province' => 'DKI Jakarta']);
        Product::create(['seller_id' => $seller->id,'category_id' => $cat->id,'name' => 'Produk New','slug' => 'produk-new','description' => str_repeat('x',60),'price' => 100,'stock' => 1,'weight' => 10,'condition' => 'new','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0]);
        Product::create(['seller_id' => $seller->id,'category_id' => $cat->id,'name' => 'Produk Used','slug' => 'produk-used','description' => str_repeat('y',60),'price' => 200,'stock' => 2,'weight' => 20,'condition' => 'used','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0]);
    }

    public function test_apply_filters_condition(): void
    {
        $this->seedProducts();
        $service = app(FilterService::class);
        $query = Product::query();
        $service->applyFilters($query, ['condition' => 'new']);
        $this->assertEquals(1, $query->count());
    }
}
