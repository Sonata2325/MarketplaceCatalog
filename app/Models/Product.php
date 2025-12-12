<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'weight',
        'condition',
        'is_active',
        'view_count',
        'sold_count',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function seller()
    {
        return $this->belongsTo(SellerModel::class, 'seller_id');
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function ratings()
    {
        return $this->hasMany(RatingComment::class);
    }

    public function approvedRatings()
    {
        return $this->ratings()->approved();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = $this->ratings()->approved()->avg('rating');
        return (float) ($avg ?? 0);
    }

    public function getTotalReviewsAttribute(): int
    {
        return (int) $this->ratings()->approved()->count();
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images()->where('is_primary', true)->orderBy('order')->first();
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function decrementStock(int $quantity): void
    {
        $quantity = max(0, $quantity);
        $newStock = max(0, $this->stock - $quantity);
        $this->update(['stock' => $newStock]);
    }
}
