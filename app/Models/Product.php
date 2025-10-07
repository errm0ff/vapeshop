<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'stock',
        'sku',
        'image',
        'gallery',
        'is_featured',
        'is_active',
        'category_id'
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2'
    ];

    // Связь: продукт принадлежит категории
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Аксессор для получения текущей цены (с учетом скидки)
    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    // Аксессор для проверки наличия скидки
    public function getHasDiscountAttribute()
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    // Аксессор для расчета процента скидки
    public function getDiscountPercentageAttribute()
    {
        if (!$this->has_discount) {
            return 0;
        }
        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }
}
