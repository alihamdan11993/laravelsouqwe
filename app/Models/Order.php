<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'totals',
        'billing_address',
        'shipping_address',
    ];

    protected $casts = [
        'totals' => 'json',
        'billing_address' => 'json',
        'shipping_address' => 'json',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
