<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Pro_attributes_options extends Model
{
    use HasFactory;

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = strtolower(str_replace(' ', '-', $value));
    }
    public function getNameAttribute($value)
    {
        return ucwords(str_replace('-', ' ', $value));
    }

    public function attribute()
    {
        return $this->belongsTo(Pro_attributes::class, 'attribute_id');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
