<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'price',
        'description',
        'category_id',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
