<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'id', 'cart_id', 'product_variant_id', 'quantity', 'custom_name', 'custom_number'
    ];
    public $incrementing = false;
    protected $keyType = 'string';

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
