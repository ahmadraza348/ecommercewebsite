<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
use HasFactory;

protected $fillable = ['name', 'slug', 'meta_keywords', 'meta_description', 'image', 'highlights'];

public function setSlugAttribute($value)
{
$this->attributes['slug'] = strtolower(str_replace(' ', '-', $value));
}

public function subcategories()
{
return $this->hasMany(Subcategory::class, 'category_id');
}
public function childcategory()
{
return $this->hasMany(Childcategory::class, 'category_id');
}

public function products()
{
return $this->hasMany(Product::class, 'category_id');
}
}
