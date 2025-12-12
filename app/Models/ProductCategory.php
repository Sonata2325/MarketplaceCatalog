<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'icon_path',
        'is_active',
        'order',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function parent()
    {
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ProductCategory::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRootCategories($query)
    {
        return $query->whereNull('parent_id');
    }

    public function getProductCountAttribute(): int
    {
        return $this->products()->count();
    }

    // Returns a usable icon URL for the category.
    public function getIconUrlAttribute(): string
    {
        $path = $this->icon_path;
        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
        }
        // Fallback inline SVG with first letter
        $letter = strtoupper(mb_substr($this->name ?? 'K', 0, 1));
        $svg = $this->svgFallback($letter);
        return 'data:image/svg+xml;utf8,'.rawurlencode($svg);
    }

    private function svgFallback(string $letter): string
    {
        $size = 64;
        $bg = '#6B7280'; // gray-500
        $cx = (int)($size/2);
        $fs = 24;
        $cy = (int)($size/2 + $fs*0.35);
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="$size" height="$size">
  <rect width="$size" height="$size" rx="8" ry="8" fill="$bg" />
  <text x="$cx" y="$cy" text-anchor="middle" font-family="Arial, sans-serif" font-size="$fs" fill="white">$letter</text>
</svg>
SVG;
    }
}
