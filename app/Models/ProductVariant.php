<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'label',
        'price_override',
        'stock',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Effective discounted unit price for this variant.
     */
    public function effectivePrice(?Product $product = null): float
    {
        $prod = $product ?: $this->product;
        $base = $this->price_override !== null ? (float) $this->price_override : (float) optional($prod)->price;
        $discount = (float) (optional($prod)->discount ?? 0);
        return round($base * (1 - $discount / 100), 2);
    }
}
