<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\RatingComment;

class RatingCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'min:10', 'max:1000'],
            'province' => ['required', 'string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $product = $this->route('product');
            $user = $this->user();
            if ($product && $user) {
                $exists = RatingComment::where('product_id', $product->id)
                    ->where('user_id', $user->id)
                    ->exists();
                if ($exists) {
                    $v->errors()->add('rating', 'Anda sudah pernah memberikan review untuk produk ini.');
                }
            }
        });
    }
}

