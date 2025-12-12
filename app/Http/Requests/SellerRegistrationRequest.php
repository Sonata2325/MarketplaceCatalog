<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SellerRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'], // Removed unique:users,email to handle re-registration logic in controller
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'store_name' => ['required', 'string', 'max:255'],
            'store_description' => ['nullable', 'string'],

            'pic_phone' => ['required', 'regex:/^[0-9]{10,13}$/'],
            'pic_street' => ['required', 'string'],
            'pic_rt' => ['nullable', 'string'],
            'pic_rw' => ['nullable', 'string'],
            'pic_village' => ['nullable', 'string'],
            'pic_district' => ['required', 'string'],
            'pic_city' => ['required', 'string'],
            'pic_province' => ['required', 'string'],
            'postal_code' => ['nullable', 'string'],

            'pic_ktp_number' => ['required', 'digits:16', 'unique:sellers,pic_ktp_number'],
            'pic_ktp_file' => ['required', 'file', 'mimes:jpg,png,pdf', 'max:2048'],
            'pic_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

            'npwp_number' => ['nullable', 'string'],
            'bank_name' => ['required', 'string'],
            'bank_account_number' => ['required', 'string'],
        ];
    }
}
