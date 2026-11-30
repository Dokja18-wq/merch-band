<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'band_name',
        'description',
        'price',
        'stock',
        'sizes',
        'image',
        'image_secondary',
        'is_available',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'sizes' => 'array',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getInStockAttribute(): bool
    {
        return $this->is_available && $this->stock > 0;
    }

    public function getAvailabilityLabelAttribute(): string
    {
        if (! $this->is_available || $this->stock <= 0) {
            return 'Habis';
        }

        if ($this->stock <= 5) {
            return "Stok Menipis ({$this->stock})";
        }

        return "Tersedia ({$this->stock})";
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->formatImageUrl($this->image);
    }

    public function getImageSecondaryUrlAttribute(): ?string
    {
        return $this->image_secondary ? $this->formatImageUrl($this->image_secondary) : null;
    }

    public function getAllImagesAttribute(): array
    {
        $images = [$this->image_url];
        if ($this->image_secondary_url) {
            $images[] = $this->image_secondary_url;
        }
        return $images;
    }

    protected function formatImageUrl(?string $img): string
    {
        if (! $img) {
            return asset('images/products/placeholder.svg');
        }

        if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }

        if (str_starts_with($img, 'images/')) {
            return asset($img);
        }

        return asset('storage/' . $img);
    }
}
