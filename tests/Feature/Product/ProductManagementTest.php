<?php

namespace Tests\Feature\Product;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function makeSeller(): array
    {
        $user = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        $profile = SellerModel::create([
            'user_id' => $user->id,
            'store_name' => 'Toko Seller',
            'slug' => 'toko-seller',
            'store_description' => 'Desc',
            'pic_name' => 'PIC Name',
            'pic_phone' => '081234567890',
            'pic_email' => 'pic@email.com',
            'pic_street' => 'Alamat',
            'pic_city' => 'Jakarta',
            'pic_province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'pic_ktp_number' => '1234567890123456',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'is_active' => true,
        ]);
        return [$user, $profile];
    }

    public function test_create_update_delete_product(): void
    {
        [$user, $profile] = $this->makeSeller();
        $this->actingAs($user);
        Storage::fake('public');
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $response = $this->post(route('seller.products.store'), [
            'name' => 'Produk A',
            'category_id' => $cat->id,
            'description' => str_repeat('x', 60),
            'price' => 100000,
            'stock' => 10,
            'weight' => 500,
            'condition' => 'new',
            'min_order' => 1,
            'images' => [UploadedFile::fake()->create('a.jpg', 100)],
        ]);
        $response->assertStatus(302);
        $product = Product::first();
        $this->assertNotNull($product);
        $this->assertEquals($profile->id, $product->seller_id);

        // Update
        $this->put(route('seller.products.update', $product), [
            'name' => 'Produk A+','category_id' => $cat->id,'description' => str_repeat('y',60),'price' => 120000,'stock' => 8,'weight' => 600,'condition' => 'used','min_order' => 2,'sku' => 'SKU-TEST'
        ])->assertStatus(302);
        $product->refresh();
        $this->assertEquals('Produk A+', $product->name);

        // Delete
        $this->delete(route('seller.products.destroy', $product))->assertStatus(302);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_upload_additional_image(): void
    {
        [$user, $profile] = $this->makeSeller();
        $this->actingAs($user);
        Storage::fake('public');
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $product = Product::create([
            'seller_id' => $profile->id,
            'category_id' => $cat->id,
            'name' => 'Produk B','slug' => 'produk-b','description' => str_repeat('d',60),'price' => 100000,'stock' => 5,'weight' => 300,'condition' => 'new','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0
        ]);
        $this->post(route('seller.products.images.store', $product), [
            'image' => UploadedFile::fake()->create('b.jpg', 100),
        ])->assertStatus(302);
        $this->assertDatabaseHas('product_images', ['product_id' => $product->id]);
    }
}
