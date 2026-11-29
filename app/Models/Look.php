<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Look extends Model
{
    protected $guarded = [];

    protected $casts = [
        'product_ids' => 'array',
    ];

    public function getProductsAttribute()
    {
        $ids = $this->product_ids ?? [];
        if (empty($ids)) {
            return collect();
        }
        return Product::whereIn('id', $ids)->get();
    }
}
