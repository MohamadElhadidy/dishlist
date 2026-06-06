<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name_ar', 'name_en', 'description_ar', 'description_en', 'price', 'calories', 'burn_minutes_walking', 'category_id', 'sort_order', 'is_active'])]
class Product extends Model
{
    use SoftDeletes;
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function favourites()
    {
        return $this->hasMany(Favourite::class);
    }

     public function allergens()
    {
        return $this->belongsToMany(Allergen::class, 'allergen_product');
    }
    
     public function nutrients()
    {
        return $this->hasMany(ProductNutrients::class);
    }
    public

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"};
    }

}
