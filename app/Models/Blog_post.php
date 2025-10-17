<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog_post extends Model
{
    use HasFactory;
    protected $fillable = [
        'meta_title',
        'meta_description',
        'long_description',
        'meta_keywords',
        'post_tags',
        'featured_image',
        'category_id',
        'status'
    ];
    public function blog_category()
    {
        return $this->belongsTo(Blog_category::class, 'category_id');
    }
}
