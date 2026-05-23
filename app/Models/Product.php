<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',       
        'price',
        'old_price',
        'type',
        'material',
        'color',
        'width',
        'height',
        'depth',
        'doors_count',
        'is_active',
        'is_hit',
        'is_new',
        'is_sale',
        'seo_title',
        'seo_description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    // Одобренные отзывы (для показа на сайте)
    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    // Все отзывы (для админки)
    public function allReviews()
    {
        return $this->hasMany(Review::class);
    }
}