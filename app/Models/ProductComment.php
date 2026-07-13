<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProductComment extends Model
{
    protected $fillable = ['user_id', 'product_id', 'comment', 'replied_comment', 'parent_id', 'status'];

    public function user_info()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
    public static function getAllComments()
    {
        return ProductComment::with('user_info')->paginate(10);
    }

    public static function getAllUserComments()
    {
        return ProductComment::where('user_id', auth()->user()->id)->with('user_info')->paginate(10);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function replies()
    {
        return $this->hasMany(ProductComment::class, 'parent_id')->where('status', 'active');
    }
    public function isAuthUserParent()
    {
        // Check if the current comment's user_id matches the Auth user
        if ($this->user_id == Auth::id()) {
            return true;
        }

        // If there's a parent comment, check recursively
        if ($this->parent_id) {
            return $this->parent->isAuthUserParent();
        }

        // Return false if no conditions matched
        return false;
    }
    public function parent()
    {
        return $this->belongsTo(ProductComment::class, 'parent_id');
    }
}
