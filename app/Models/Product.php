<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category', 'color', 'category_id', 'color_id', 'price', 'stock'];

    public function categoryOption()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function colorOption()
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
