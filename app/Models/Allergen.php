<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name_ar', 'name_en', 'description_ar', 'description_en', 'icon'])]
class Allergen extends Model
{
    public function products()
    {
        return $this->belongsToMany(Product::class, 'allergen_product');
    }
}
