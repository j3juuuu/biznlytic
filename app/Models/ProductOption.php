<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOption extends Model
{
    protected $fillable = ['type', 'name', 'color_hex'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
