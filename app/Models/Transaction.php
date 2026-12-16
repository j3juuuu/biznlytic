<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity', 'marketplace', 'sold_at'];

    protected $casts = ['sold_at' => 'date'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
