<?php

namespace Tests\Unit\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Models\User;
use App\Services\SearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_products_returns_results(): void
    {
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $sellerUser = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        $seller = SellerModel::create(['user_id' => $sellerUser->id, 'store_name' => 'Toko Alpha', 'slug' => 'toko-alpha', 'is_active' => true]);
        Product::create([
            'seller_id' => $seller->id,
            'category_id' => $cat->id,
            'name' => 'Laptop Bagus','slug' => 'laptop-bagus','description' => str_repeat('desc',20),'price' => 1000000,'stock' => 3,'weight' => 1000,'condition' => 'new','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0
        ]);

        $service = app(SearchService::class);
        $result = $service->searchProducts('Laptop', []);
        $this->assertGreaterThan(0, $result->total());
    }
}
