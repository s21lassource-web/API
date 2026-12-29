<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // PROTECTION DES COLONNES MODIFIABLES
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'photo',
        'miniature',
        'price',
        'discount',
        'stock',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
