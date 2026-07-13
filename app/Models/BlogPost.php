<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'category_id',
        'post_title',
        'post_content',
        'post_slug',
        'featured_image',
    ];

    public function subCategory()
    {
        return $this->belongsTo(BlogSubCategory::class, 'category_id');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where('post_title', 'LIKE', $term);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class, 'post_id')->whereNull('parent_id')->where('status', 'active')->with('user_info')->orderBy('id', 'DESC');
    }
    
    public function allComments()
    {
        return $this->hasMany(BlogComment::class, 'post_id')->where('status', 'active');
    }
    
}

