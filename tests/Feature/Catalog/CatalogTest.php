<?php

namespace Tests\Feature\Catalog;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function seedProduct(): Product
    {
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $user = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        $seller = SellerModel::create(['user_id' => $user->id, 'store_name' => 'Toko', 'slug' => 'toko', 'is_active' => true]);
        return Product::create([
            'seller_id' => $seller->id,
            'category_id' => $cat->id,
            'name' => 'Produk C','slug' => 'produk-c','description' => str_repeat('c',60),'price' => 100000,'stock' => 5,'weight' => 300,'condition' => 'new','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0
        ]);
    }

    public function test_homepage_loads(): void
    {
        $this->seedProduct();
        $this->get('/')->assertStatus(200);
    }

    public function test_product_detail_loads(): void
    {
        $p = $this->seedProduct();
        $this->get(route('products.show', $p->slug))->assertStatus(200);
    }

    public function test_search_functionality(): void
    {
        $this->seedProduct();
        $this->get('/search?q=Produk')->assertStatus(200);
    }

    public function test_filter_by_category(): void
    {
        $this->seedProduct();
        $this->get('/?category=elektronik')->assertStatus(200);
    }
}
