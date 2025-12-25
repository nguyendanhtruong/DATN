<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'brand_id', 'category_id', 'name', 'slug', 'price', 'sale_price', 'image', 'gallery',
        'short_description', 'description', 'stock', 'sold', 'rating', 'review_count',
        'is_featured', 'is_new', 'status'
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}