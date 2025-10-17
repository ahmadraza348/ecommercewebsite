<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
use HasFactory;

protected $fillable = ['category_id', 'name', 'slug'];

public function setSlugAttribute($value)
{
$this->attributes['slug'] = strtolower(str_replace(' ', '-', $value));
}

public function category()
{
return $this->belongsTo(Category::class, 'category_id');
}
public function childcategory()
{
return $this->hasMany(Childcategory::class, 'subcategory_id');
}
}
