<?php

namespace Tests\Feature\Rating;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\RatingComment;
use App\Models\SellerModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RatingTest extends TestCase
{
    use RefreshDatabase;

    protected function seedProduct(): Product
    {
        $cat = ProductCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $sellerUser = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        $seller = SellerModel::create(['user_id' => $sellerUser->id, 'store_name' => 'Toko', 'slug' => 'toko', 'is_active' => true]);
        return Product::create([
            'seller_id' => $seller->id,
            'category_id' => $cat->id,
            'name' => 'Produk D','slug' => 'produk-d','description' => str_repeat('d',60),'price' => 100000,'stock' => 5,'weight' => 300,'condition' => 'new','min_order' => 1,'is_active' => true,'view_count' => 0,'sold_count' => 0
        ]);
    }

    public function test_submit_rating_and_prevent_duplicate(): void
    {
        Notification::fake();
        $p = $this->seedProduct();
        $visitor = User::factory()->create(['role' => 'visitor', 'is_verified' => true]);
        $this->actingAs($visitor);

        $this->post(route('reviews.store', $p), ['rating' => 5, 'comment' => str_repeat('good',3), 'province' => 'DKI Jakarta'])->assertStatus(302);
        $this->assertDatabaseHas('ratings_comments', ['product_id' => $p->id, 'user_id' => $visitor->id]);

        // Duplicate should fail
        $this->post(route('reviews.store', $p), ['rating' => 4, 'comment' => str_repeat('ok',5), 'province' => 'DKI Jakarta'])
            ->assertSessionHasErrors('rating');
    }

    public function test_mark_review_as_helpful(): void
    {
        $p = $this->seedProduct();
        $visitor = User::factory()->create(['role' => 'visitor', 'is_verified' => true]);
        $this->actingAs($visitor);
        $review = RatingComment::create(['product_id' => $p->id, 'user_id' => $visitor->id, 'rating' => 5]);
        $this->post(route('reviews.helpful', $review))->assertStatus(302);
        $review->refresh();
        $this->assertEquals(1, $review->helpful_count);
    }
}
