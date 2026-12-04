<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'shipping_cost',
        'status',
        'order_date',
        'payment_method',
        'street',
        'city',
        'state',
        'zip',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id')
            ->withPivot('quantity', 'unit_price');
    }

    public function total()
    {
        $total = 0;

        foreach ($this->products as $product) {
            $total += $product->pivot->quantity * $product->pivot->unit_price;
        }

        return $total + $this->shipping_cost;
    }
}
