<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active'
    ];

    // Связь: категория имеет много продуктов
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Аксессор для получения активных продуктов
    public function getActiveProductsAttribute()
    {
        return $this->products()->where('is_active', true)->get();
    }
}
