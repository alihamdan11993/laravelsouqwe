<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['product_variant_id','warehouse_id','qty'];

    public function variant(){ return $this->belongsTo(ProductVariant::class, 'product_variant_id'); }
    public function warehouse(){ return $this->belongsTo(Warehouse::class); }
}
