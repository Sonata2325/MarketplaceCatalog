<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\RatingComment;

class GuestRatingCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Siapa pun boleh mengirim sebagai guest
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'min:10', 'max:1000'],
            'province' => ['required', 'string'],
            'guest_name' => ['required', 'string', 'min:3', 'max:100'],
            'guest_email' => ['required', 'email', 'max:150'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $product = $this->route('product');
            $email = (string) $this->input('guest_email');
            if ($product && $email) {
                $exists = RatingComment::where('product_id', $product->id)
                    ->where('guest_email', $email)
                    ->exists();
                if ($exists) {
                    $v->errors()->add('guest_email', 'Email ini sudah pernah memberikan review untuk produk ini.');
                }
            }
        });
    }
}

