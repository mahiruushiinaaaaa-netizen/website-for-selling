<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Combo extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_active',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'combo_product')->withPivot('quantity');
    }

    public function getRegularPriceAttribute()
    {
        return $this->products->sum(function ($product) {
            return $product->price * $product->pivot->quantity;
        });
    }

    public function getSavingsAttribute()
    {
        $regular = $this->regular_price;
        if ($regular <= 0) return 0;
        return $regular - $this->price;
    }
}
