<?php

namespace Tests\Feature\Report;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reports_generate_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_verified' => true]);
        $this->actingAs($admin);
        $this->get(route('admin.reports.sellers'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
        $this->get(route('admin.reports.sellers-location'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
        $this->get(route('admin.reports.products-rating'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_seller_reports_generate_pdf(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_verified' => true]);
        // minimal seller profile
        \App\Models\SellerModel::create(['user_id' => $seller->id, 'store_name' => 'Toko', 'slug' => 'toko', 'is_active' => true]);
        $this->actingAs($seller);
        $this->get(route('seller.reports.product-stock'))->assertStatus(200)->assertHeader('content-type', 'application/pdf');
        $this->get(route('seller.reports.product-rating'))->assertStatus(200)->assertHeader('content-type', 'application/pdf');
        $this->get(route('seller.reports.low-stock'))->assertStatus(200)->assertHeader('content-type', 'application/pdf');
    }
}
