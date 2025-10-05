<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Cart extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id','currency','totals'];

    protected $casts = [
        'totals' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }
}
