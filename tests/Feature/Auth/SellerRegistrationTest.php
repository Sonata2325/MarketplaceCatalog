<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SellerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_registration_success(): void
    {
        Mail::fake();
        Storage::fake('public');

        $response = $this->post(route('seller.register'), [
            'name' => 'Seller Demo',
            'email' => 'seller+test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'store_name' => 'Toko Test',
            'store_description' => 'Deskripsi toko test',
            'phone_number' => '081234567890',
            'address' => 'Alamat',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'ktp_number' => '1234567890123456',
            'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
            'npwp_number' => null,
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', ['email' => 'seller+test@example.com', 'role' => 'seller']);
        $user = User::where('email', 'seller+test@example.com')->first();
        $this->assertDatabaseHas('seller_profiles', ['user_id' => $user->id, 'store_name' => 'Toko Test']);
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'duplicate@example.com']);
        Storage::fake('public');
        $response = $this->post(route('seller.register'), [
            'name' => 'Seller Demo',
            'email' => 'duplicate@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'store_name' => 'Toko Test',
            'phone_number' => '081234567890',
            'address' => 'Alamat',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'ktp_number' => '1234567890123456',
            'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
        ]);
        $response->assertSessionHasErrors('email');
    }

    public function test_email_verification_flow(): void
    {
        Storage::fake('public');
        Mail::fake();
        $this->post(route('seller.register'), [
            'name' => 'Seller Demo',
            'email' => 'verify@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'store_name' => 'Toko Verify',
            'phone_number' => '081234567890',
            'address' => 'Alamat',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'ktp_number' => '1234567890123456',
            'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
        ]);

        $user = User::where('email', 'verify@example.com')->first();
        $token = \App\Models\VerificationToken::where('user_id', $user->id)->first();
        $this->get(route('seller.verify', ['token' => $token->token]))->assertStatus(200);
        $user->refresh();
        $this->assertTrue((bool) $user->is_verified);
    }

    public function test_resend_verification(): void
    {
        $user = User::factory()->create(['role' => 'seller', 'is_verified' => false]);
        $this->actingAs($user);
        Mail::fake();
        $this->post('/seller/resend-verification')->assertStatus(302);
    }
}

