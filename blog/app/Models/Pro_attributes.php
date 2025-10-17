<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pro_attributes_options;

class Pro_attributes extends Model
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

    public function attribute_options()
    {
        return $this->hasMany(pro_attributes_options::class, 'attribute_id');
    }
}
