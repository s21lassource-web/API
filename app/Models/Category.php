<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Category extends Model

{
    // PROTECTION DES COLONNES MODIFIABLES
   protected $fillable = [
        'name',
        'icon',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
