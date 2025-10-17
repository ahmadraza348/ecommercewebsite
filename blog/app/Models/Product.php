<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Product model
class Product extends Model
{
    use HasFactory;

    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'product_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }
    public function childCategory()
    {
        return $this->belongsTo(Childcategory::class, 'childcategory_id');
    }
    public function brands()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
    public function attributes()
    {
        return $this->hasMany(Pro_attributes::class, 'product_id');
    }
    public function attribute_options()
    {
        return $this->hasMany(Pro_attributes_options::class, 'product_id');
    }
    public function cart()
    {
        return $this->hasOne(Cart::class, 'pro_id');
    }


    // Scope to filter products by category slug
    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function ($query) use ($categorySlug) {
            $query->where(['slug' => $categorySlug]);
        });
    }
    // Scope to filter products by subcategory slug
    public function scopeBySubcategory($query, $subcategorySlug)
    {
        return $query->whereHas('subcategory', function ($query) use ($subcategorySlug) {
            $query->where(['slug' => $subcategorySlug]);
        });
    }
    // Scope to filter products by child category slug
    public function scopeByChildCategory($query, $slug)
    {
        return $query->whereHas('childCategory', function ($query) use ($slug) {
            $query->where(['slug' => $slug]);
        });
    }
}
