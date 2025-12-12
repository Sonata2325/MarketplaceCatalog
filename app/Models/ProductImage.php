<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'path',
        'alt_text',
        'is_primary',
        'order',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getFullUrlAttribute(): ?string
    {
        $p = $this->image_path ?? $this->path;
        if (!$p) return null;
        $url = Storage::url($p);
        if (Storage::disk('public')->exists($p) || file_exists(public_path('storage/'.str_replace(['\\','/'], DIRECTORY_SEPARATOR, $p)))) {
            return $url;
        }
        $label = $this->alt_text ?? ($this->product->name ?? 'Produk');
        $label = htmlspecialchars(mb_substr($label, 0, 32));
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480">
  <rect width="640" height="480" fill="rgb(229,231,235)" />
  <text x="16" y="240" font-family="Arial, sans-serif" font-size="18" fill="rgb(107,114,128)">$label</text>
  <text x="16" y="270" font-family="Arial, sans-serif" font-size="14" fill="rgb(107,114,128)">placeholder</text>
</svg>
SVG;
        return 'data:image/svg+xml;utf8,'.rawurlencode($svg);
    }
}
