<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock',
        'sku',
        'barcode',
        'main_image',
        'gallery',
        'brand_id',
        'is_active',
        'type',
        'status',
    ];

    protected $casts = [
        'name' => 'array',
        'slug' => 'array',
        'description' => 'array',
        'gallery' => 'array',
        'is_active' => 'boolean',
    ];

    // ✅ علاقة مع الأقسام (many-to-many)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    // ✅ علاقة مع العلامة التجارية
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
