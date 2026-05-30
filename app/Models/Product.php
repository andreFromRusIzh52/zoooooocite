<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'price',
        'discount_percent',
        'description',
        'image',
        'animal_type',
        'age_type',
        'brand',
        'is_popular',
        'is_new',
        'stock_quantity',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_percent' => 'integer',
        'is_popular' => 'boolean',
        'is_new' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function getDiscountPriceAttribute()
    {
        if ($this->discount_percent && $this->discount_percent > 0) {
            return $this->price - ($this->price * $this->discount_percent / 100);
        }
        return null;
    }
}