<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
