<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id';

    public $timestamps = false;

    protected $fillable = [
        'sku',
        'item_name',
        'description',
        'price',
        'image',
        'brand',
        'court_type',
        'color',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'product_id', 'order_id')
            ->withPivot('quantity', 'unit_price');
    }
}
