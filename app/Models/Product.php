<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'title',
        'slug',
        'category', // legacy string for filters
        'category_id',
        'description',
        'image',
        'gallery',
        'status',
        'price',
        'sale_price',
        'in_stock',
        'stock',
        'sku',
        'weight',
        'width',
        'height',
        'depth',
        'color',
        'material',
        'brand',
        'tags',
        'product_type'
    ];

    protected $attributes = [
        'status' => 'draft'
    ];

    protected $casts = [
        'gallery' => 'array',
        'in_stock' => 'boolean',
        'price' => 'integer',
        'sale_price' => 'integer',
        'stock' => 'integer',
        'weight' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'depth' => 'decimal:2',
        'tags' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image
            ? Storage::url($this->image)
            : 'https://placehold.co/600x600/e5e7eb/a3a3a3?text=No+Image';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Check if product has a discount
     */
    public function hasDiscount()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentageAttribute()
    {
        if (!$this->hasDiscount()) {
            return 0;
        }
        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    /**
     * Get the final price (sale price if available, otherwise regular price)
     */
    public function getFinalPriceAttribute()
    {
        return $this->hasDiscount() ? $this->sale_price : $this->price;
    }
}
